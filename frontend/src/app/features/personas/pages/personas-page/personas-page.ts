import { Component } from '@angular/core';
import { Persona } from '../../models/persona.model';
import { PersonaCard } from '../../components/persona-card/persona-card';

@Component({
  selector: 'app-personas-page',
  standalone: true,
  imports: [PersonaCard],
  templateUrl: './personas-page.html',
  styleUrl: './personas-page.css'
})
export class PersonasPage {

  personas: Persona[] = [
    {
      id: 1,
      nombre: 'Carlos Rodríguez',
      estadoEconomico: 'me_debe'
    },
    {
      id: 2,
      nombre: 'María González',
      estadoEconomico: 'le_debo'
    },
    {
      id: 3,
      nombre: 'Andrés Pérez',
      estadoEconomico: 'saldado'
    },
    {
      id: 4,
      nombre: 'Laura Martínez',
      estadoEconomico: 'me_debe'
    }
  ];

}
