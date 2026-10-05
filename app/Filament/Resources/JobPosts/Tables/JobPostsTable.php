<?php

namespace App\Filament\Resources\JobPosts\Tables;

use App\Models\JobPost;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class JobPostsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('published_at', 'desc')
            ->columns([
                TextColumn::make('title')->label('Título')->searchable()->limit(60)->wrap(),
                TextColumn::make('company.name')->label('Empresa')->searchable(),
                TextColumn::make('category.name')->label('Categoria'),
                TextColumn::make('status')->badge()
                    ->formatStateUsing(fn (string $state) => JobPost::STATUSES[$state] ?? $state)
                    ->color(fn (string $state) => $state === 'published' ? 'success' : 'gray'),
                IconColumn::make('closed_at')->label('Aberta')
                    ->state(fn (JobPost $record) => $record->isOpen())->boolean(),
                IconColumn::make('is_featured')->label('Destaque')->boolean(),
                TextColumn::make('published_at')->label('Publicada')->dateTime('d/m/Y H:i')->sortable(),
                TextColumn::make('link_checked_at')->label('Link conferido')->since()->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')->options(JobPost::STATUSES),
                SelectFilter::make('category')->label('Categoria')->relationship('category', 'name'),
                TernaryFilter::make('open')->label('Situação')
                    ->trueLabel('Abertas')->falseLabel('Encerradas')
                    ->queries(
                        true: fn (Builder $q) => $q->whereNull('closed_at')->where(fn ($w) => $w->whereNull('valid_through')->orWhereDate('valid_through', '>=', today())),
                        false: fn (Builder $q) => $q->where(fn ($w) => $w->whereNotNull('closed_at')->orWhereDate('valid_through', '<', today())),
                    ),
            ])
            ->recordActions([
                Action::make('ver')->label('Ver')->icon('heroicon-o-arrow-top-right-on-square')
                    ->url(fn (JobPost $record) => $record->url(), shouldOpenInNewTab: true),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
