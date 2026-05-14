<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages;
use App\Models\Category;
use App\Models\Product;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\RichEditor;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-cube';
    protected static ?string $navigationLabel = 'Produk & Layanan';
    protected static ?string $modelLabel = 'Produk';
    protected static ?string $pluralModelLabel = 'Produk & Layanan';
    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Informasi Utama')->schema([
                TextInput::make('name')
                    ->label('Nama Produk')
                    ->required()
                    ->maxLength(255)
                    ->columnSpan(2),

                TextInput::make('slug')
                    ->label('Slug URL')
                    ->disabled()
                    ->dehydrated(false)
                    ->placeholder('Otomatis dari nama')
                    ->helperText('Slug dibuat otomatis dari nama produk.')
                    ->columnSpan(2),

                Select::make('category_id')
                    ->label('Kategori')
                    ->options(Category::where('type', 'product')->pluck('name', 'id'))
                    ->searchable()
                    ->nullable(),

                TextInput::make('sort_order')
                    ->label('Urutan Tampil')
                    ->numeric()
                    ->default(0),

                Toggle::make('is_published')
                    ->label('Tampilkan di Website')
                    ->default(false)
                    ->columnSpanFull(),

                Textarea::make('excerpt')
                    ->label('Ringkasan Singkat')
                    ->rows(2)
                    ->maxLength(500)
                    ->columnSpanFull(),
            ])->columns(2),

            Section::make('Deskripsi Lengkap')->schema([
                RichEditor::make('description')
                    ->label('Deskripsi')
                    ->required()
                    ->toolbarButtons([
                        'bold', 'italic', 'underline', 'strike',
                        'h2', 'h3', 'bulletList', 'orderedList',
                        'link', 'blockquote', 'undo', 'redo',
                    ])
                    ->columnSpanFull(),
            ]),

            Section::make('Gambar')->schema([
                FileUpload::make('featured_image')
                    ->label('Gambar Utama')
                    ->image()
                    ->directory('products')
                    ->imagePreviewHeight('200')
                    ->columnSpanFull(),

                FileUpload::make('gallery')
                    ->label('Galeri Foto')
                    ->image()
                    ->multiple()
                    ->directory('products/gallery')
                    ->reorderable()
                    ->columnSpanFull(),
            ]),

            Section::make('Spesifikasi Teknis')->schema([
                KeyValue::make('specifications')
                    ->label('Spesifikasi')
                    ->keyLabel('Parameter')
                    ->valueLabel('Nilai')
                    ->addActionLabel('Tambah Spesifikasi')
                    ->columnSpanFull(),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('featured_image')
                    ->label('Foto')
                    ->square()
                    ->defaultImageUrl(asset('images/placeholder.png')),

                TextColumn::make('name')
                    ->label('Nama Produk')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('category.name')
                    ->label('Kategori')
                    ->badge()
                    ->sortable(),

                ToggleColumn::make('is_published')
                    ->label('Tampil'),

                TextColumn::make('sort_order')
                    ->label('Urutan')
                    ->sortable(),

                TextColumn::make('updated_at')
                    ->label('Diperbarui')
                    ->dateTime('d M Y')
                    ->sortable(),
            ])
            ->defaultSort('sort_order')
            ->filters([
                SelectFilter::make('category_id')
                    ->label('Kategori')
                    ->options(Category::where('type', 'product')->pluck('name', 'id')),

                TernaryFilter::make('is_published')
                    ->label('Status Tampil')
                    ->trueLabel('Ditampilkan')
                    ->falseLabel('Disembunyikan'),
            ])
            ->actions([EditAction::make()])
            ->bulkActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit'   => Pages\EditProduct::route('/{record}/edit'),
        ];
    }
}
