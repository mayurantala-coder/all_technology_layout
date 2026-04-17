import { Component } from '@angular/core';
import { InnerHeaderComponent } from '../../components/inner-header/inner-header.component';
import { FooterComponent } from '../../components/footer/footer.component';

@Component({
  selector: 'app-home',
  standalone: true,
  imports: [InnerHeaderComponent, FooterComponent],
  templateUrl: './home.component.html',
})
export class HomeComponent {}
