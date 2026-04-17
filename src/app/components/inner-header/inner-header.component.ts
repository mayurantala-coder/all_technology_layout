import { Component } from '@angular/core';
import { Router } from '@angular/router';
import { RouterLink } from '@angular/router';

@Component({
  selector: 'app-inner-header',
  standalone: true,
  imports: [RouterLink],
  templateUrl: './inner-header.component.html',
})
export class InnerHeaderComponent {
  constructor(private router: Router) {}

  scrollToTop(): void {
    window.scrollTo({ top: 0, behavior: 'smooth' });
  }

  logout(): void {
    this.router.navigate(['/']);
  }

  isActiveRoute(path: string): boolean {
    return this.router.url === path;
  }

  closeOffcanvasAndNavigate(event: Event, path: string): void {
    event.preventDefault();
    const offcanvasEl = document.getElementById('offcanvasInnerNavbar');

    if (offcanvasEl && (window as any).bootstrap?.Offcanvas) {
      const instance = (window as any).bootstrap.Offcanvas.getOrCreateInstance(offcanvasEl);
      const handleHidden = () => {
        offcanvasEl.removeEventListener('hidden.bs.offcanvas', handleHidden as EventListener);
        this.router.navigate([path]);
      };
      offcanvasEl.addEventListener('hidden.bs.offcanvas', handleHidden as EventListener);
      instance.hide();
      return;
    }

    this.router.navigate([path]);
  }
}
