import { Injectable } from '@angular/core';
import { HttpClient } from '@angular/common/http';
import { Observable } from 'rxjs';
import { Emploi } from '../models/emploi.model';

@Injectable({ providedIn: 'root' })
export class EmploiService {
  private apiUrl = 'http://127.0.0.1:8000/api/emplois';
  constructor(private http: HttpClient) {}
  getAll(): Observable<Emploi[]> { return this.http.get<Emploi[]>(this.apiUrl); }
}
