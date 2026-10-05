<?php

namespace App\Services;

use Anthropic\Client;
use App\Models\Category;
use App\Models\JobLead;
use RuntimeException;

/**
 * Transforma uma vaga coletada (descrição oficial) num artigo original via Claude API.
 * Devolve os campos já no formato do JobPost.
 */
class ArticleWriter
{
    private const MODEL = 'claude-opus-5-5';

    private ?Client $client = null;

    private function client(): Client
    {
        if (! $this->client) {
            $key = config('portal.anthropic_key');
            if (! $key) {
                throw new RuntimeException('ANTHROPIC_API_KEY não configurada no .env');
            }
            $this->client = new Client(apiKey: $key);
        }

        return $this->client;
    }

    /**
     * @return array{data: array, usage: array}
     */
    /**
     * @param  string[]  $steps  Etapas oficiais do processo seletivo (página da vaga)
     */
    public function write(JobLead $lead, array $steps = []): array
    {
        $message = $this->client()->beta->messages->create(
            model: self::MODEL,
            maxTokens: 16000,
            system: [
                ['type' => 'text', 'text' => $this->systemPrompt(), 'cacheControl' => ['type' => 'ephemeral']],
            ],
            messages: [
                ['role' => 'user', 'content' => $this->userPrompt($lead, $steps)],
            ],
            outputConfig: [
                'effort' => 'medium',
                'format' => ['type' => 'json_schema', 'schema' => $this->schema()],
            ],
            // Se o modelo recusar por política, o servidor tenta o modelo substituto padrão
            fallbacks: 'default',
            betas: ['server-side-fallback-2026-07-01'],
        );

        if ($message->stopReason === 'refusal') {
            throw new RuntimeException('Recusado pelo modelo: '.($message->stopDetails?->category ?? 'sem categoria'));
        }
        if ($message->stopReason === 'max_tokens') {
            throw new RuntimeException('Resposta cortada por limite de tokens');
        }

        $json = null;
        foreach ($message->content as $block) {
            if ($block->type === 'text') {
                $json = json_decode($block->text, true);
                break;
            }
        }
        if (! is_array($json)) {
            throw new RuntimeException('Resposta sem JSON válido');
        }

        return [
            'data' => $json,
            'usage' => [
                'model' => $message->model,
                'input' => $message->usage->inputTokens,
                'output' => $message->usage->outputTokens,
                'cache_read' => $message->usage->cacheReadInputTokens,
                'cache_write' => $message->usage->cacheCreationInputTokens,
            ],
        ];
    }

    private function userPrompt(JobLead $lead, array $steps): string
    {
        $description = trim(html_entity_decode(strip_tags(str_replace(['<br>', '</p>', '</li>'], "\n", $lead->description)), ENT_QUOTES | ENT_HTML5, 'UTF-8'));

        $facts = [
            'Cargo (como anunciado)' => $lead->title,
            'Empresa' => $lead->company,
            'Tipo de contratação (Gupy)' => $lead->type,
            'Modelo de trabalho' => 'remoto',
            'Publicada em' => optional($lead->source_published_at)->format('d/m/Y'),
            'Inscrições até' => optional($lead->deadline)->format('d/m/Y') ?? 'não informado',
            'Plataforma de candidatura' => 'Gupy',
        ];

        if ($steps) {
            $facts['Etapas do processo seletivo (página oficial, em ordem)'] = implode(' → ', $steps);
        }

        $lines = collect($facts)->map(fn ($v, $k) => "- $k: $v")->implode("\n");

        return "Escreva o artigo para a vaga abaixo.\n\n<dados_da_vaga>\n$lines\n</dados_da_vaga>\n\n<descricao_oficial>\n$description\n</descricao_oficial>";
    }

    private function systemPrompt(): string
    {
        $categories = Category::orderBy('sort')->get()
            ->map(fn ($c) => "- {$c->slug}: {$c->name}")->implode("\n");

        return <<<PROMPT
Você é redator sênior do OportunIQ (oportuniq.com), portal brasileiro de vagas de emprego home office. Cada artigo apresenta uma única vaga real e leva o leitor à candidatura no site oficial. O público são brasileiros procurando trabalho remoto, muitos lendo no celular.

Você recebe os dados e a descrição oficial publicada pela empresa na Gupy. Escreva um artigo em português do Brasil, 100% original, que explique a vaga melhor do que o anúncio.

## Fidelidade aos fatos
- Use só fatos presentes na descrição oficial. Não invente salário, benefícios, requisitos, etapas do processo, número de vagas, nem dados da empresa que não estejam no texto.
- Quando um dado importante não for informado (ex.: salário), diga com clareza que a empresa não divulgou.
- Você pode acrescentar contexto geral e útil que não dependa da empresa: o que o cargo costuma fazer no dia a dia, como funciona o cadastro na Gupy, como se preparar para a entrevista. Deixe claro quando for orientação geral.
- Não copie frases da descrição oficial. Reescreva com suas palavras, reorganizando a informação. Nomes próprios, tecnologias e certificações podem ser mantidos.

## Estilo
- Parágrafos curtos (2 a 3 frases), linguagem direta, tom profissional e acolhedor, sem exageros de marketing.
- Use listas para responsabilidades, requisitos e passos. Use negrito com moderação.
- Não use emojis.
- Escreva "home office" ou "remoto" naturalmente no texto, sem repetir à exaustão.

## Estrutura de content_html
HTML simples (apenas p, h2, h3, ul, ol, li, strong, em, blockquote). Não inclua h1, imagens, links nem o botão de candidatura (o site adiciona). Siga esta ordem, com estes H2 exatos quando houver conteúdo para eles:
1. Introdução de 2 a 3 parágrafos sem título: qual é a vaga, a empresa, o modelo de contratação e por que vale a leitura.
2. <h2>Sobre a empresa</h2>
3. <h2>O que você vai fazer</h2> com lista de responsabilidades
4. <h2>Requisitos para a vaga</h2> com lista; separe obrigatórios de diferenciais (h3 "Obrigatórios" e "Diferenciais") quando o anúncio fizer essa distinção
5. <h2>Benefícios</h2> com lista, só se o anúncio citar benefícios
6. <h2>Como se candidatar</h2> com lista ordenada do passo a passo. Quando os dados trouxerem as etapas oficiais do processo seletivo, use exatamente essas etapas, na ordem, explicando em uma frase o que costuma acontecer em cada uma (ex.: o que é um teste de perfil comportamental). Sem etapas oficiais, descreva o caminho geral na Gupy e avise que a empresa não detalhou o processo
7. <h2>Dicas para se destacar</h2> com 3 a 5 dicas específicas para este cargo
Extensão total: entre 600 e 1.000 palavras.

## Demais campos
- title: título H1 com até 70 caracteres, incluindo cargo, empresa e "home office" ou "remota". Ex.: "Vaga Home Office de Analista de Dados na Empresa X".
- excerpt: 1 a 2 frases que resumem a vaga (até 220 caracteres).
- meta_title: até 60 caracteres. meta_description: entre 130 e 155 caracteres, convidando ao clique sem prometer o que a vaga não oferece.
- job_title: o cargo limpo, com capitalização normal (sem códigos internos tipo "RHA4111", sem caixa alta).
- company_name: o nome da empresa contratante, curto e sem slogan. O campo "Empresa" dos dados às vezes traz uma frase de marketing da página de carreiras (ex.: "Vem para a RNP!"); nesse caso extraia o nome real (ex.: "RNP"). Use esse nome em todo o texto.
- seniority: Estágio, Júnior, Pleno, Sênior, Especialista, Coordenação, Gerência ou null.
- category: escolha a mais adequada entre os slugs abaixo. Use "sem-experiencia" apenas se o anúncio disser que não exige experiência.
$categories
- salary_min / salary_max: salário ou bolsa mensal em reais só se o anúncio informar. Valor único vai nos dois campos. Não confunda com valores de benefícios (vale-refeição, auxílios) nem com valores por hora; nesses casos use null.
- requirements e benefits: listas curtas (itens de até 12 palavras) com o mesmo conteúdo das seções.
- faq: 3 a 4 perguntas que um candidato realmente faria sobre esta vaga, com respostas de 1 a 3 frases baseadas no anúncio.
- publishable: false se a vaga não for de fato remota para quem mora no Brasil, se for banco de talentos genérico, ou se a descrição for insuficiente para um artigo útil. Explique em reject_reason; caso contrário reject_reason é null.
PROMPT;
    }

    private function schema(): array
    {
        $str = ['type' => 'string'];
        $nullableStr = ['type' => ['string', 'null']];
        $nullableNum = ['type' => ['number', 'null']];

        $properties = [
            'publishable' => ['type' => 'boolean'],
            'reject_reason' => $nullableStr,
            'title' => $str,
            'excerpt' => $str,
            'meta_title' => $str,
            'meta_description' => $str,
            'job_title' => $str,
            'company_name' => $str,
            'seniority' => $nullableStr,
            'category' => ['type' => 'string', 'enum' => Category::pluck('slug')->all()],
            'salary_min' => $nullableNum,
            'salary_max' => $nullableNum,
            'content_html' => $str,
            'requirements' => ['type' => 'array', 'items' => $str],
            'benefits' => ['type' => 'array', 'items' => $str],
            'faq' => [
                'type' => 'array',
                'items' => [
                    'type' => 'object',
                    'properties' => ['question' => $str, 'answer' => $str],
                    'required' => ['question', 'answer'],
                    'additionalProperties' => false,
                ],
            ],
        ];

        return [
            'type' => 'object',
            'properties' => $properties,
            'required' => array_keys($properties),
            'additionalProperties' => false,
        ];
    }
}
