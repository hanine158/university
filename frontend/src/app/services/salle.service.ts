import { Injectable } from '@angular/core';
import { HttpClient } from '@angular/common/http';
import { Observable } from 'rxjs';
import { Salle } from '../models/salle.model';

@Injectable({ providedIn: 'root' })
export class SalleService {
  private apiUrl = 'http://127.0.0.1:8000/api/salles';
  constructor(private http: HttpClient) {}
  getAll(): Observable<Salle[]> { return this.http.get<Salle[]>(this.apiUrl); }
}
