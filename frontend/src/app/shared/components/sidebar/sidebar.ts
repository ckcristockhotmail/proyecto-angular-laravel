
import { Component, output } from '@angular/core';
import { CommonModule } from '@angular/common';

export type AppModule = 'personas' | 'contabilidad' | 'inventario' | 'tareas';

@Component({
  selector: 'app-sidebar',
  standalone: true,
  imports: [CommonModule],
  templateUrl: './sidebar.html',
  styleUrl: './sidebar.css'
})
export class Sidebar {
  moduleSelected = output<AppModule>();

  selectedModule: AppModule = 'personas';

  modules: { id: AppModule; label: string; icon: string }[] = [
  { id: 'personas', label: 'Personas', icon: '👥' },
  { id: 'contabilidad', label: 'Contabilidad', icon: '💰' },
  { id: 'inventario', label: 'Inventario', icon: '📦' },
  { id: 'tareas', label: 'Tareas', icon: '📋' }
];

  selectModule(module: AppModule): void {
    this.selectedModule = module;
    this.moduleSelected.emit(module);
  }
}
