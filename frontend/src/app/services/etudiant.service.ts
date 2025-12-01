import { Injectable } from '@angular/core';
import { HttpClient } from '@angular/common/http';
import { Observable } from 'rxjs';
import { Etudiant } from '../models/etudiant.model';

@Injectable({ providedIn: 'root' })
export class EtudiantService {
  private apiUrl = 'http://127.0.0.1:8000/api/etudiants';
  constructor(private http: HttpClient) {}
  getAll(): Observable<Etudiant[]> { return this.http.get<Etudiant[]>(this.apiUrl); }
}
