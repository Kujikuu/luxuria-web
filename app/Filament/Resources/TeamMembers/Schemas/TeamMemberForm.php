<?php

namespace App\Filament\Resources\TeamMembers\Schemas;

use App\Models\TeamMember;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Schema;

class TeamMemberForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('Team member')
                    ->tabs([
                        Tabs\Tab::make('English')
                            ->schema([
                                TextInput::make('name')
                                    ->required()
                                    ->maxLength(255)
                                    ->placeholder('Full name'),
                                TextInput::make('role')
                                    ->required()
                                    ->maxLength(255)
                                    ->placeholder('e.g. Real Estate Consultant'),
                            ])
                            ->columns(2),
                        Tabs\Tab::make('العربية')
                            ->schema([
                                TextInput::make('name_ar')
                                    ->label('الاسم')
                                    ->maxLength(255),
                                TextInput::make('role_ar')
                                    ->label('المسمى الوظيفي')
                                    ->maxLength(255),
                            ])
                            ->columns(2),
                    ])
                    ->columnSpanFull(),
                Section::make('Portrait')
                    ->description('Use a 4:5 portrait. Photos are converted to compressed WebP automatically.')
                    ->schema([
                        FileUpload::make('image')
                            ->label('Portrait')
                            ->required()
                            ->image()
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->maxSize(5120)
                            ->disk('public')
                            ->directory(TeamMember::IMAGE_DIRECTORY)
                            ->visibility('public')
                            ->imageEditor()
                            ->imageEditorAspectRatios(['4:5'])
                            ->imagePreviewHeight('250')
                            ->columnSpanFull(),
                    ]),
                Section::make('Display Settings')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('sort_order')
                                    ->numeric()
                                    ->minValue(0)
                                    ->default(0)
                                    ->helperText('Lower numbers appear first. You can also drag rows in the list.'),
                                Toggle::make('is_active')
                                    ->label('Published')
                                    ->default(true)
                                    ->helperText('Only published members show on the About page'),
                            ]),
                    ]),
            ]);
    }
}
