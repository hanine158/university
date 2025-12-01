import { Component, OnInit } from '@angular/core';
import { CommonModule } from '@angular/common';
import { ProfService } from '../../services/prof.service';
import { Prof } from '../../models/prof.model';

@Component({
  selector: 'app-prof-list',
  standalone: true,
  imports: [CommonModule],
  template: `
    <h2>Liste des professeurs</h2>
    <ul>
      <li *ngFor="let prof of profs">
        {{ prof.nom }} {{ prof.prenom }} - {{ prof.email }}
      </li>
    </ul>
  `
})
export class ProfListComponent implements OnInit {
  profs: Prof[] = [];

  constructor(private profService: ProfService) {}

  ngOnInit(): void {
    this.profService.getAll().subscribe({
      next: (data) => (this.profs = data),
      error: (err) => console.error('Erreur API Prof:', err)
    });
  }
}
