<?php

namespace App\Http\Controllers;

class PageController extends Controller
{
    private const PAGES = [
        'sobre' => ['Sobre o OportunIQ', 'Quem somos, como trabalhamos e por que cada vaga publicada aqui leva você direto à candidatura oficial.'],
        'como-verificamos' => ['Como verificamos as vagas', 'O processo editorial do OportunIQ: de onde vêm as vagas, como checamos cada uma e o que fazemos quando uma vaga encerra.'],
        'contato' => ['Contato', 'Fale com a equipe do OportunIQ: sugestões, correções de vagas e parcerias.'],
        'politica-de-privacidade' => ['Política de Privacidade', 'Como o OportunIQ trata dados pessoais, cookies e anúncios, em conformidade com a LGPD.'],
        'termos-de-uso' => ['Termos de Uso', 'Condições de uso do OportunIQ e responsabilidades sobre as vagas divulgadas.'],
    ];

    public function show(string $page)
    {
        abort_unless(isset(self::PAGES[$page]), 404);
        [$title, $description] = self::PAGES[$page];

        return view('pages.'.$page, [
            'title' => $title,
            'seo' => [
                'title' => $title,
                'description' => $description,
                'canonical' => url('/'.$page),
            ],
        ]);
    }

    public static function slugs(): array
    {
        return array_keys(self::PAGES);
    }
}
