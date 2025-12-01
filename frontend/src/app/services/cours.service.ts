import { Injectable } from '@angular/core';
import { HttpClient } from '@angular/common/http';
import { Observable } from 'rxjs';
import { Cours } from '../models/cours.model';

@Injectable({ providedIn: 'root' })
export class CoursService {
  private apiUrl = 'http://127.0.0.1:8000/api/cours';
  constructor(private http: HttpClient) {}
  getAll(): Observable<Cours[]> { return this.http.get<Cours[]>(this.apiUrl); }
}
