import { Injectable, inject } from '@angular/core';
import { HttpClient } from '@angular/common/http';
import { timeout } from 'rxjs';

@Injectable({
  providedIn: 'root'
})
export class Api {
  private http = inject(HttpClient);

  private apiUrl = 'http://127.0.0.1:8000/api';

  checkHealth() {
    return this.http
      .get(`${this.apiUrl}/health`)
      .pipe(timeout(5000));
  }
}