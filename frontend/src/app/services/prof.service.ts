import { Injectable } from '@angular/core';
import { HttpClient } from '@angular/common/http';
import { Observable } from 'rxjs';
import { Prof } from '../models/prof.model';

@Injectable({ providedIn: 'root' })
export class ProfService {
  private apiUrl = 'http://127.0.0.1:8000/api/profs';
  constructor(private http: HttpClient) {}
  getAll(): Observable<Prof[]> { return this.http.get<Prof[]>(this.apiUrl); }
}
