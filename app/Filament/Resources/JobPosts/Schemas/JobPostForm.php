<?php

namespace App\Filament\Resources\JobPosts\Schemas;

use App\Models\JobPost;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class JobPostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Section::make('Artigo')
                    ->columnSpan(2)
                    ->schema([
                        TextInput::make('title')->label('Título do artigo (H1)')->required()->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (?string $state, Set $set, ?JobPost $record) => $record ? null : $set('slug', Str::slug((string) $state))),
                        TextInput::make('slug')->label('URL')->prefix('/vagas/')->required()->unique(ignoreRecord: true),
                        Textarea::make('excerpt')->label('Resumo (aparece abaixo do título)')->rows(3),
                        RichEditor::make('content')->label('Conteúdo')->required()
                            ->toolbarButtons([['bold', 'italic', 'link'], ['h2', 'h3'], ['bulletList', 'orderedList', 'blockquote', 'table'], ['undo', 'redo']]),
                        TagsInput::make('requirements')->label('Requisitos')->placeholder('Digite e tecle Enter'),
                        TagsInput::make('benefits')->label('Benefícios')->placeholder('Digite e tecle Enter'),
                        Repeater::make('faq')->label('Perguntas frequentes')
                            ->schema([
                                TextInput::make('question')->label('Pergunta')->required(),
                                Textarea::make('answer')->label('Resposta')->rows(2)->required(),
                            ])
                            ->collapsible()->defaultItems(0),
                    ]),

                Section::make('Publicação')
                    ->columnSpan(1)
                    ->schema([
                        Select::make('status')->options(JobPost::STATUSES)->default('draft')->required(),
                        DateTimePicker::make('published_at')->label('Publicado em'),
                        Toggle::make('is_featured')->label('Destaque na home'),
                        DatePicker::make('valid_through')->label('Inscrições até'),
                        DateTimePicker::make('closed_at')->label('Encerrada em')
                            ->helperText('Preencha quando a vaga encerrar.'),
                        Select::make('category_id')->label('Categoria')->relationship('category', 'name'),
                        Select::make('company_id')->label('Empresa')->relationship('company', 'name')->searchable()->preload()
                            ->createOptionForm([
                                TextInput::make('name')->label('Nome')->required()
                                    ->live(onBlur: true)->afterStateUpdated(fn (?string $state, Set $set) => $set('slug', Str::slug((string) $state))),
                                TextInput::make('slug')->required(),
                                TextInput::make('website')->url(),
                            ]),
                    ]),

                Section::make('Dados da vaga')
                    ->columnSpan(2)
                    ->columns(2)
                    ->schema([
                        TextInput::make('job_title')->label('Cargo')->required(),
                        Select::make('employment_type')->label('Contratação')->options(JobPost::EMPLOYMENT_TYPES)->default('FULL_TIME')->required(),
                        TextInput::make('seniority')->label('Nível')->placeholder('Júnior, Pleno, Sênior...'),
                        TextInput::make('location')->label('Localização')->default('Brasil')->required(),
                        TextInput::make('salary_min')->label('Salário mínimo')->numeric()->prefix('R$'),
                        TextInput::make('salary_max')->label('Salário máximo')->numeric()->prefix('R$'),
                        Select::make('salary_unit')->label('Salário por')->options(JobPost::SALARY_UNITS)->default('MONTH'),
                        TextInput::make('salary_text')->label('Salário em texto')->placeholder('Ex.: A combinar')
                            ->helperText('Substitui a faixa numérica na exibição.'),
                        DatePicker::make('date_posted')->label('Data da vaga na fonte'),
                    ]),

                Section::make('Links')
                    ->columnSpan(1)
                    ->schema([
                        TextInput::make('apply_url')->label('Link oficial de candidatura')->url()->required(),
                        TextInput::make('apply_source')->label('Plataforma')->placeholder('Gupy, LinkedIn, site da empresa...'),
                        TextInput::make('source_url')->label('Onde encontramos (interno)')->url()
                            ->helperText('Não aparece no site.'),
                    ]),

                Section::make('SEO')
                    ->columnSpan(2)
                    ->collapsed()
                    ->schema([
                        TextInput::make('meta_title')->label('Meta title')->maxLength(70)->helperText('Vazio = usa o título do artigo.'),
                        Textarea::make('meta_description')->label('Meta description')->maxLength(160)->rows(2),
                        TextInput::make('image_url')->label('URL da imagem (Open Graph)')->url(),
                    ]),
            ]);
    }
}
