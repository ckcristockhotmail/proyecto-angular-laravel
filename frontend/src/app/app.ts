
import { Component, inject, OnInit, signal } from '@angular/core';
import { JsonPipe } from '@angular/common';
import {
  IonApp,
  IonHeader,
  IonToolbar,
  IonTitle,
  IonContent,
  IonCard,
  IonCardHeader,
  IonCardTitle,
  IonCardContent
} from '@ionic/angular';

import { Api } from './services/api';

@Component({
  selector: 'app-root',
  standalone: true,
  imports: [
    JsonPipe,
    IonApp,
    IonHeader,
    IonToolbar,
    IonTitle,
    IonContent,
    IonCard,
    IonCardHeader,
    IonCardTitle,
    IonCardContent
  ],
  templateUrl: './app.html'
})
export class App implements OnInit {

  private api = inject(Api);

  response = signal<any>(null);
  error = signal<any>(null);
  status = signal('Conectando con Laravel...');

  ngOnInit(): void {
    this.api.checkHealth().subscribe({
      next: (data) => {
        this.status.set('Conexión exitosa');
        this.response.set(data);
      },
      error: (err) => {
        this.status.set('Error: ' + err.message);
        this.error.set({
          status: err.status,
          message: err.message,
          url: err.url
        });
      }
    });
  }
}
