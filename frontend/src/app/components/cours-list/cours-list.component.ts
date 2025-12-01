import { Component, OnInit } from '@angular/core';
import { CommonModule } from '@angular/common';
import { CoursService } from '../../services/cours.service';
import { Cours } from '../../models/cours.model';

@Component({
  selector: 'app-cours-list',
  standalone: true,
  imports: [CommonModule],
  template: `
    <h2>Liste des cours</h2>
    <ul>
      <li *ngFor="let cours of coursList">
        {{ cours.nom }} - Prof: {{ cours.professeur }} - Salle: {{ cours.salle }} - Horaire: {{ cours.horaire }}
      </li>
    </ul>
  `
})
export class CoursListComponent implements OnInit {
  coursList: Cours[] = [];

  constructor(private coursService: CoursService) {}

  ngOnInit(): void {
    this.coursService.getAll().subscribe({
      next: data => this.coursList = data,
      error: err => console.error('Erreur API Cours:', err)
    });
  }
}
