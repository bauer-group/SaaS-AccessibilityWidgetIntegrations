import { Component, Input, PLATFORM_ID, Inject, OnDestroy, OnInit } from '@angular/core';
import { isPlatformBrowser } from '@angular/common';
import { type WidgetConfig, loadWidget } from './widget-config.generated.js';

export {
  openAccessibilityWidget,
  closeAccessibilityWidget,
  resetAccessibilityWidget,
  setAccessibilityWidgetFeature,
  getAccessibilityWidgetState,
  getAccessibilityWidget,
} from './widget-config.generated.js';

/**
 * Typed from the shared MIT schema (config/widget-config.mjs), so this wrapper keeps
 * no dependency on the (AGPL) widget package. Unknown config keys pass through.
 */
export type {
  WidgetConfig,
  WidgetApi,
  WidgetState,
  WidgetEventMap,
  WidgetOpenOptions,
  WidgetPosition,
  WidgetLocale,
  FeatureId,
  ProfileId,
} from './widget-config.generated.js';

/** Loads the widget when it is created and removes it with the last instance destroyed. */
@Component({
  selector: 'accessibility-widget',
  standalone: true,
  template: '',
})
export class AccessibilityWidgetComponent implements OnInit, OnDestroy {
  /** Loader script URL. Default: the CDN. */
  @Input() loaderSrc?: string;
  /** Core URL, only for a self-hosted core that is not next to the loader file. */
  @Input() coreSrc?: string;
  @Input() config: WidgetConfig = {};

  private remove?: () => void;

  constructor(@Inject(PLATFORM_ID) private readonly platformId: object) {}

  ngOnInit(): void {
    if (isPlatformBrowser(this.platformId)) this.remove = loadWidget(this);
  }

  ngOnDestroy(): void {
    this.remove?.();
  }
}
