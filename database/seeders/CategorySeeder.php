<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['tecnologia', 'Tecnologia e TI', 'Vagas home office em tecnologia e TI',
                'Desenvolvimento, dados, suporte técnico, QA e infraestrutura estão entre as áreas que mais contratam no modelo 100% remoto. Aqui você encontra vagas para todos os níveis, de estágio a sênior.'],
            ['atendimento', 'Atendimento ao Cliente', 'Vagas home office de atendimento ao cliente',
                'Atendimento por chat, e-mail e telefone é uma das portas de entrada mais comuns para o trabalho remoto. Muitas vagas aceitam candidatos sem experiência e oferecem treinamento.'],
            ['sem-experiencia', 'Sem Experiência', 'Vagas home office sem experiência',
                'Vagas remotas que não exigem experiência anterior na função: atendimento, vendas, digitação, moderação de conteúdo e programas de estágio e trainee.'],
            ['vendas', 'Vendas e Comercial', 'Vagas home office de vendas e comercial',
                'SDR, BDR, executivo de contas e inside sales: o comercial remoto cresce em empresas de tecnologia e serviços, geralmente com salário fixo mais comissão.'],
            ['marketing', 'Marketing e Conteúdo', 'Vagas home office de marketing e conteúdo',
                'Redação, social media, SEO, tráfego pago e análise de marketing: vagas remotas para quem trabalha com comunicação e crescimento digital.'],
            ['administrativo', 'Administrativo e Financeiro', 'Vagas home office administrativas e financeiras',
                'Assistente administrativo, analista financeiro, contas a pagar e receber, faturamento e backoffice em modelo totalmente remoto.'],
            ['design', 'Design e Criação', 'Vagas home office de design',
                'UX, UI, design gráfico e produto: vagas remotas para designers de todos os níveis em empresas brasileiras e internacionais.'],
            ['recursos-humanos', 'Recursos Humanos', 'Vagas home office de recursos humanos',
                'Recrutamento, departamento pessoal, people analytics e business partner em empresas que trabalham 100% remoto.'],
            ['educacao', 'Educação e Idiomas', 'Vagas home office de educação e idiomas',
                'Professores, tutores, instrutores de idiomas e produtores de conteúdo educacional para plataformas e escolas online.'],
            ['saude', 'Saúde', 'Vagas home office na área da saúde',
                'Telemedicina, enfermagem em teleatendimento, psicologia online e funções administrativas de saúde que podem ser feitas de casa.'],
            ['internacionais', 'Vagas Internacionais', 'Vagas home office em empresas internacionais',
                'Empresas do exterior que contratam profissionais morando no Brasil, normalmente como PJ ou por plataformas de contratação global, com pagamento em dólar ou euro.'],
            ['freelancer', 'Freelancer e Projetos', 'Vagas home office freelancer e por projeto',
                'Trabalhos por projeto, temporários e meio período para quem quer complementar a renda ou montar a própria agenda.'],
        ];

        foreach ($categories as $i => [$slug, $name, $headline, $description]) {
            Category::updateOrCreate(['slug' => $slug], [
                'name' => $name,
                'headline' => $headline,
                'description' => '<p>'.$description.'</p><p>Todas as vagas são verificadas na página oficial da empresa e trazem o link direto para a candidatura.</p>',
                'sort' => $i + 1,
            ]);
        }
    }
}
