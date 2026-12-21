import { Component } from '@angular/core';
import { Sidebar, AppModule } from '../../shared/components/sidebar/sidebar';
import { PersonasPage } from '../../features/personas/pages/personas-page/personas-page';

@Component({
  selector: 'app-main-layout',
  standalone: true,
  imports: [Sidebar, PersonasPage],
  templateUrl: './main-layout.html',
  styleUrl: './main-layout.css'
})
export class MainLayout {

  selectedModule: AppModule = 'personas';

  onModuleSelected(module: AppModule): void {
    this.selectedModule = module;
  }
}