// Compiled ahead of time by ngc (test/tsconfig.json), the way an Angular app is.
// Fails with NG2012 when the published component lacks its compiled metadata, and
// with a type error when an input does not match.
import { Component } from '@angular/core';
import {
  AccessibilityWidgetComponent,
  type WidgetConfig,
} from '@bauer-group/accessibility-widget-angular';

@Component({
  selector: 'app-root',
  standalone: true,
  imports: [AccessibilityWidgetComponent],
  template: '<accessibility-widget [config]="config" />',
})
export class AppComponent {
  readonly config: WidgetConfig = { position: 'bottom-left', locale: 'de' };
}
