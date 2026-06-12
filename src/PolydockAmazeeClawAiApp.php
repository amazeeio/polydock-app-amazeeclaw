<?php

declare(strict_types=1);

namespace Amazeeio\PolydockAppAmazeeclaw;

use Amazeeio\PolydockAppAmazeeclaw\Traits\Claim\ClaimAppInstanceTrait;
use Amazeeio\PolydockAppAmazeeclaw\Traits\Create\PostCreateAppInstanceTrait;
use Amazeeio\PolydockAppAmazeeclaw\Traits\Create\PreCreateAppInstanceTrait;
use Amazeeio\PolydockAppAmazeeclaw\Traits\UsesManualAmazeeAiCredentials;
use Filament\Forms;
use Filament\Infolists;
use FreedomtechHosting\PolydockApp\Attributes\PolydockAppInstanceFields;
use FreedomtechHosting\PolydockApp\Attributes\PolydockAppStoreFields;
use FreedomtechHosting\PolydockApp\Attributes\PolydockAppTitle;
use FreedomtechHosting\PolydockApp\Contracts\HasAppInstanceFormFields;
use FreedomtechHosting\PolydockApp\Contracts\HasStoreAppFormFields;
use FreedomtechHosting\PolydockAppAmazeeioGeneric\PolydockAiApp as GenericPolydockAiApp;

#[PolydockAppTitle('AmazeeClaw AI App')]
#[PolydockAppStoreFields]
#[PolydockAppInstanceFields]
class PolydockAmazeeClawAiApp extends GenericPolydockAiApp implements HasAppInstanceFormFields, HasStoreAppFormFields
{
    use ClaimAppInstanceTrait;
    use PostCreateAppInstanceTrait;
    use PreCreateAppInstanceTrait;
    use UsesManualAmazeeAiCredentials;

    public static string $version = '0.1.10';

    #[\Override]
    public static function getStoreAppFormSchema(): array
    {
        return [
            Forms\Components\TextInput::make('openclaw_default_model')
                ->label('openClawDefaultModel')
                ->placeholder('e.g. kimi-k2.5')
                ->maxLength(255)
                ->helperText('Default model for OpenClaw amazee.ai behavior. Used when instance value is not set.'),
            Forms\Components\Select::make('amazeeai_key_mode')
                ->label('Amazee AI Key Mode')
                ->options([
                    'manual' => 'Inject keys manually / from request data',
                    'auto' => 'Auto-generate keys via amazee.ai API',
                ])
                ->default('manual')
                ->helperText('Choose whether to auto-generate AI keys using the Amazee AI backend, or inject them manually.'),
        ];
    }

    #[\Override]
    public static function getStoreAppInfolistSchema(): array
    {
        return [
            Infolists\Components\TextEntry::make('openclaw_default_model')
                ->label('openClawDefaultModel')
                ->placeholder('Not configured'),
            Infolists\Components\TextEntry::make('amazeeai_key_mode')
                ->label('Amazee AI Key Mode')
                ->placeholder('Inject keys manually / from request data'),
        ];
    }

    #[\Override]
    public static function getAppInstanceFormSchema(): array
    {
        return [
            Forms\Components\TextInput::make('openclaw_default_model')
                ->label('openClawDefaultModel')
                ->placeholder('e.g. kimi-k2.5')
                ->maxLength(255)
                ->helperText('Optional override for this specific instance.'),
            Forms\Components\Select::make('amazeeai_key_mode')
                ->label('Amazee AI Key Mode')
                ->options([
                    'manual' => 'Inject keys manually / from request data',
                    'auto' => 'Auto-generate keys via amazee.ai API',
                ])
                ->default('manual')
                ->helperText('Optional override for this specific instance.'),
        ];
    }

    #[\Override]
    public static function getAppInstanceInfolistSchema(): array
    {
        return [
            Infolists\Components\TextEntry::make('openclaw_default_model')
                ->label('openClawDefaultModel')
                ->placeholder('Not configured'),
            Infolists\Components\TextEntry::make('amazeeai_key_mode')
                ->label('Amazee AI Key Mode')
                ->placeholder('Inject keys manually / from request data'),
        ];
    }
}
