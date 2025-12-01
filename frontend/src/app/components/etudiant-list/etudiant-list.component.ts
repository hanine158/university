import { Component, OnInit } from '@angular/core';
import { CommonModule } from '@angular/common';
import { EtudiantService } from '../../services/etudiant.service';
import { Etudiant } from '../../models/etudiant.model';

@Component({
  selector: 'app-etudiant-list',
  standalone: true,
  imports: [CommonModule],
  template: `
    <h2>Liste des étudiants</h2>
    <ul>
      <li *ngFor="let etudiant of etudiants">
        {{ etudiant.nom }} {{ etudiant.prenom }} - {{ etudiant.email }}
      </li>
    </ul>
  `
})
export class EtudiantListComponent implements OnInit {
  etudiants: Etudiant[] = [];
  constructor(private etudiantService: EtudiantService) {}
  ngOnInit(): void {
    this.etudiantService.getAll().subscribe({
      next: data => this.etudiants = data,
      error: err => console.error('Erreur API Étudiants:', err)
    });
  }
}
