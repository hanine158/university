import { Component, OnInit } from '@angular/core';
import { CommonModule } from '@angular/common';
import { SalleService } from '../../services/salle.service';
import { Salle } from '../../models/salle.model';

@Component({
  selector: 'app-salle-list',
  standalone: true,
  imports: [CommonModule],
  template: `
    <h2>Liste des salles</h2>
    <ul>
      <li *ngFor="let salle of salles">
        {{ salle.nom }} - Capacité: {{ salle.capacite }}
      </li>
    </ul>
  `
})
export class SalleListComponent implements OnInit {
  salles: Salle[] = [];
  constructor(private salleService: SalleService) {}
  ngOnInit(): void {
    this.salleService.getAll().subscribe({
      next: data => this.salles = data,
      error: err => console.error('Erreur API Salles:', err)
    });
  }
}
