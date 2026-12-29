// Livewire and Alpine are bundled here and started once. The layouts must use
// @livewireScriptConfig, never @livewireScripts or an Alpine CDN tag: those would
// start a second copy (duplicate warnings and "Cannot redefine property: $persist").
import { Livewire, Alpine } from '../../vendor/livewire/livewire/dist/livewire.esm';
import Clipboard from '@ryangjchandler/alpine-clipboard'
import { initClipPlayer } from './clip-player';
import { initForms } from './forms';

Alpine.plugin(Clipboard)

Livewire.start()

initForms()
initClipPlayer()
