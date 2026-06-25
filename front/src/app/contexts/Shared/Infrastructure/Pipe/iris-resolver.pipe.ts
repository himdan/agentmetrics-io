import { Injectable, Pipe, PipeTransform, inject } from '@angular/core';
import { HttpClient, HttpHeaders } from '@angular/common/http';
import { Observable, shareReplay } from 'rxjs';
import { Iris } from '../../Domain/model';


@Injectable({
  providedIn: 'root',
})
export class IrisCache {

  private readonly cache = new Map<string, Observable<unknown>>();

  get(key: string): Observable<unknown>|undefined {
      return this.cache.get(key);
  }
  has(key: string): boolean {
    return this.cache.has(key);
  }
  set(key: string, value: Observable<unknown>): this {
    this.cache.set(key, value);
    return this;
  }

}

@Pipe({
  name: 'irisResolve',
  standalone: true,
  pure: false,
})
export class IrisResolverPipe implements PipeTransform {
  private readonly http = inject(HttpClient);
  private readonly cache = inject(IrisCache)

  transform<T>(value: Iris<T>): Observable<T> {
    const iri = '/backend' + value.toString();
    if (!this.cache.has(iri)) {
      const headers = new HttpHeaders({
        'Accept': 'application/json'
      });
      this.cache.set(iri, this.http.get<T>(iri, { headers }).pipe(shareReplay(1)));
    }
    return this.cache.get(iri) as Observable<T>;
  }
}
