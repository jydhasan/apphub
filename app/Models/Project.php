<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Project extends Model {
    protected $guarded = [];
    const TYPES = [
        'android' => 'Android app', 'windows' => 'Windows app', 'web' => 'Web app',
        'excel' => 'Excel macro', 'arduino' => 'Arduino / IoT', 'other' => 'Other code',
    ];
    const HELP = [
        'android' => 'Download the APK, allow "Install unknown apps" for your browser, open the file and tap Install.',
        'windows' => 'Run the installer. If SmartScreen appears, choose More info, then Run anyway.',
        'web' => 'Open the link in any browser. No install needed.',
        'excel' => 'Unblock the file (right-click, Properties), open it in Excel and click Enable Content.',
        'arduino' => 'Unzip, open the .ino file in Arduino IDE, select the Uno board and port, then Upload.',
        'other' => 'See the source page or README for requirements and run steps.',
    ];
    public function getRouteKeyName() { return 'id'; }
}
