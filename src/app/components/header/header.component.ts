import { Component } from '@angular/core';
import { RouterLink } from '@angular/router';

@Component({
  selector: 'app-header',
  standalone: true,
  imports: [RouterLink],
  templateUrl: './header.component.html',
})
export class HeaderComponent {
  activeSection = '';

  scrollToTop(): void {
    window.scrollTo({ top: 0, behavior: 'smooth' });
    this.activeSection = 'home';
  }

  private scrollToSectionById(sectionId: string): void {
    const section = document.getElementById(sectionId);
    if (section) {
      section.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
  }

  scrollToSection(event: Event, sectionId: string): void {
    event.preventDefault();
    this.activeSection = sectionId;
    this.scrollToSectionById(sectionId);
  }

  closeOffcanvasAndScroll(event: Event, sectionId: string): void {
    event.preventDefault();
    this.activeSection = sectionId;
    const offcanvasEl = document.getElementById('offcanvasNavbar');

    if (offcanvasEl && (window as any).bootstrap?.Offcanvas) {
      const instance = (window as any).bootstrap.Offcanvas.getOrCreateInstance(offcanvasEl);
      instance.hide();
    }

    setTimeout(() => this.scrollToSectionById(sectionId), 250);
  }
}
