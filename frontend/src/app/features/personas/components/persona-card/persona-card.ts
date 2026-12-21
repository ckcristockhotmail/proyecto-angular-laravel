
import { Component, input } from '@angular/core';
import { Persona } from '../../models/persona.model';

@Component({
  selector: 'app-persona-card',
  standalone: true,
  templateUrl: './persona-card.html',
  styleUrl: './persona-card.css'
})
export class PersonaCard {
  persona = input.required<Persona>();
}
