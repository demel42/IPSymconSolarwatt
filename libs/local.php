<?php

declare(strict_types=1);

trait SolarwattLocalLib
{
    public static $IS_FORBIDDEN = IS_EBASE + 10;
    public static $IS_SERVERERROR = IS_EBASE + 11;
    public static $IS_HTTPERROR = IS_EBASE + 12;
    public static $IS_INVALIDDATA = IS_EBASE + 13;

    private function GetFormStatus()
    {
        $formStatus = $this->GetCommonFormStatus();

        $formStatus[] = ['code' => self::$IS_FORBIDDEN, 'icon' => 'error', 'caption' => 'Instance is inactive (access forbidden)'];
        $formStatus[] = ['code' => self::$IS_SERVERERROR, 'icon' => 'error', 'caption' => 'Instance is inactive (server error)'];
        $formStatus[] = ['code' => self::$IS_HTTPERROR, 'icon' => 'error', 'caption' => 'Instance is inactive (http error)'];
        $formStatus[] = ['code' => self::$IS_INVALIDDATA, 'icon' => 'error', 'caption' => 'Instance is inactive (invalid data)'];

        return $formStatus;
    }

    public static $STATUS_INVALID = 0;
    public static $STATUS_VALID = 1;
    public static $STATUS_RETRYABLE = 2;

    private function CheckStatus()
    {
        switch ($this->GetStatus()) {
            case IS_ACTIVE:
                $class = self::$STATUS_VALID;
                break;
            case self::$IS_SERVERERROR:
            case self::$IS_HTTPERROR:
            case self::$IS_INVALIDDATA:
                $class = self::$STATUS_RETRYABLE;
                break;
            default:
                $class = self::$STATUS_INVALID;
                break;
        }

        return $class;
    }

    private function ModuleVarProfile(string $ident)
    {
        switch ($ident) {
            case 'Solarwatt.Duration':
                $def = [
                    'varType'      => VARIABLETYPE_INTEGER,
                    'suffix'       => ' s',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => 'Clock',
                    'associations' => [],
                ];
                break;
            case 'Solarwatt.MB':
                $def = [
                    'varType'      => VARIABLETYPE_FLOAT,
                    'suffix'       => ' MB',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => '',
                    'associations' => [],
                ];
                break;
            case 'Solarwatt.GB':
                $def = [
                    'varType'      => VARIABLETYPE_FLOAT,
                    'suffix'       => ' GB',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => '',
                    'associations' => [],
                ];
                break;
            case 'Solarwatt.Load':
                $def = [
                    'varType'      => VARIABLETYPE_FLOAT,
                    'suffix'       => '',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 2,
                    'icon'         => '',
                    'associations' => [],
                ];
                break;
            case 'Solarwatt.Percent':
                $def = [
                    'varType'      => VARIABLETYPE_FLOAT,
                    'suffix'       => ' %',
                    'min'          => 0,
                    'max'          => 100,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => '',
                    'associations' => [],
                ];
                break;
            case 'Solarwatt.Temperature':
                $def = [
                    'varType'      => VARIABLETYPE_FLOAT,
                    'suffix'       => ' °C',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => '',
                    'associations' => [],
                ];
                break;
            case 'Solarwatt.Wh':
                $def = [
                    'varType'      => VARIABLETYPE_FLOAT,
                    'suffix'       => ' Wh',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => '',
                    'associations' => [],
                ];
                break;
            case 'Solarwatt.kWh':
                $def = [
                    'varType'      => VARIABLETYPE_FLOAT,
                    'suffix'       => ' kWh',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 1,
                    'icon'         => '',
                    'associations' => [],
                ];
                break;
            case 'Solarwatt.W':
                $def = [
                    'varType'      => VARIABLETYPE_FLOAT,
                    'suffix'       => ' W',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => '',
                    'associations' => [],
                ];
                break;
            case 'Solarwatt.kW':
                $def = [
                    'varType'      => VARIABLETYPE_FLOAT,
                    'suffix'       => ' kW',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 1,
                    'icon'         => '',
                    'associations' => [],
                ];
                break;
            case 'Solarwatt.PowermeterDirection':
                $associations = [
                    ['Wert' => 'IN', 'Name' => $this->Translate('Purchase'), 'Farbe' => -1],
                    ['Wert' => 'OUT', 'Name' => $this->Translate('Feed-in'), 'Farbe' => -1],
                    ['Wert' => 'BIDIRECTIONAL', 'Name' => $this->Translate('In both directions'), 'Farbe' => -1],
                ];
                $def = [
                    'varType'      => VARIABLETYPE_STRING,
                    'suffix'       => '',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => '',
                    'associations' => $associations,
                ];
                break;
            case 'Solarwatt.BatteryConverterMode':
                $associations = [
                    ['Wert' => 'OFF', 'Name' => $this->Translate('Off'), 'Farbe' => -1],
                    ['Wert' => 'CHARGING', 'Name' => $this->Translate('Charging'), 'Farbe' => -1],
                    ['Wert' => 'DISCHARGING', 'Name' => $this->Translate('Discharging'), 'Farbe' => -1],
                ];
                $def = [
                    'varType'      => VARIABLETYPE_STRING,
                    'suffix'       => '',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => '',
                    'associations' => $associations,
                ];
                break;
            default:
                $def = false;
                break;
        }
        return $def;
    }

    private function ModuleVarProfileNames()
    {
        return [
            'Solarwatt.Duration',
            'Solarwatt.MB',
            'Solarwatt.GB',
            'Solarwatt.Load',
            'Solarwatt.Percent',
            'Solarwatt.Temperature',
            'Solarwatt.Wh',
            'Solarwatt.kWh',
            'Solarwatt.W',
            'Solarwatt.kW',
            'Solarwatt.PowermeterDirection',
            'Solarwatt.BatteryConverterMode',
        ];
    }

    private function InstallVarProfiles(bool $reInstall = false)
    {
        if ($reInstall) {
            $this->SendDebug(__FUNCTION__, 'reInstall=' . $this->bool2str($reInstall), 0);
        }

        $idents = $this->ModuleVarProfileNames();
        foreach ($idents as $ident) {
            $def = $this->ModuleVarProfile($ident);
            $this->CreateVarProfile($ident, $def['varType'], $def['suffix'], $def['min'], $def['max'], $def['stepSize'], $def['digits'], $def['icon'], $def['associations'], $reInstall);
        }
    }

    // Darstellung statt Variablenprofil (aufgerufen von CommonMaintainVariable(), nur wenn Darstellungen gewählt sind)
    private function ModuleMaintainVariable(string $ident, string $profile, bool $withAction)
    {
        // Leistung und Energie abgestuft (W/kW/MW/GW bzw. Wh/kWh/MWh/GWh), unabhängig von der Einheit der Variable
        switch ($profile) {
            case 'Solarwatt.W':
                return $this->ScaledValuePresentation('W', 0);
            case 'Solarwatt.kW':
                return $this->ScaledValuePresentation('W', 1);
            case 'Solarwatt.Wh':
                return $this->ScaledValuePresentation('Wh', 0);
            case 'Solarwatt.kWh':
                return $this->ScaledValuePresentation('Wh', 1);
            default:
                break;
        }

        $def = $this->ModuleVarProfile($profile);
        if ($def == false) {
            return null;
        }
        return $this->VarProfile2Presentation($def, $withAction);
    }
}
