import { Component } from '@angular/core';
import { InnerHeaderComponent } from '../../components/inner-header/inner-header.component';
import { FooterComponent } from '../../components/footer/footer.component';

@Component({
  selector: 'app-about',
  standalone: true,
  imports: [InnerHeaderComponent, FooterComponent],
  templateUrl: './about.component.html',
})
export class AboutComponent {}
