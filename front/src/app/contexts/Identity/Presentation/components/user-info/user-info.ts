import { Component, Input } from '@angular/core';
import { NgFor } from '@angular/common';

@Component({
  selector: 'app-user-info',
  imports: [NgFor],
  templateUrl: './user-info.html',
  styleUrl: './user-info.css',
})
export class UserInfo {
  @Input({ required: true }) username!: string;
  @Input({ required: true }) email!: string;
  @Input({ required: true }) roles!: string[];
}
