import { Component, OnInit } from '@angular/core';
import { CommonModule } from '@angular/common';
import { EmploiService } from '../../services/emploi.service';
import { Emploi } from '../../models/emploi.model';

@Component({
  selector: 'app-emploi-list',
  standalone: true,
  imports: [CommonModule],
  template: `
    <h2>Emplois du temps</h2>
    <ul>
      <li *ngFor="let emploi of emplois">
        {{ emploi.jour }} - {{ emploi.horaire }} - Cours: {{ emploi.cours }} - Prof: {{ emploi.professeur }} - Salle: {{ emploi.salle }}
      </li>
    </ul>
  `
})
export class EmploiListComponent implements OnInit {
  emplois: Emploi[] = [];

  constructor(private emploiService: EmploiService) {}

  ngOnInit(): void {
    this.emploiService.getAll().subscribe({
      next: data => this.emplois = data,
      error: err => console.error('Erreur API Emplois:', err)
    });
  }
}
