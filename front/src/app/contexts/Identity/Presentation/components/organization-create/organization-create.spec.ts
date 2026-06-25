import { TestBed } from '@angular/core/testing';
import { provideHttpClientTesting } from '@angular/common/http/testing';
import { HttpTestingController } from '@angular/common/http/testing';
import { provideHttpClient, withInterceptors } from '@angular/common/http';
import { provideRouter } from '@angular/router';
import { OrganizationCreate } from './organization-create';

describe('OrganizationCreate', () => {
  async function setup(): Promise<{ fixture: any; controller: HttpTestingController }> {
    await TestBed.configureTestingModule({
      imports: [OrganizationCreate],
      providers: [
        provideRouter([]),
        provideHttpClient(withInterceptors([])),
        provideHttpClientTesting(),
      ],
    }).compileComponents();

    const fixture = TestBed.createComponent(OrganizationCreate);
    fixture.detectChanges();
    await fixture.whenStable();

    const controller = TestBed.inject(HttpTestingController);

    return { fixture, controller };
  }

  it('creates the component', async () => {
    const { fixture } = await setup();
    expect(fixture.componentInstance).toBeTruthy();
  });

  it('shows required error when name is empty and touched', async () => {
    const { fixture } = await setup();
    const input = fixture.nativeElement.querySelector('#name')!;

    input.dispatchEvent(new Event('blur'));
    fixture.detectChanges();
    await fixture.whenStable();

    const errors = fixture.nativeElement.querySelector('.org-create__errors');
    expect(errors?.textContent).toContain('Organization name is required.');
  });

  it('shows maxlength error when name exceeds 255 characters', async () => {
    const { fixture } = await setup();
    const input = fixture.nativeElement.querySelector('#name')!;
    const component = fixture.componentInstance;

    component.form.controls.name.setValue('a'.repeat(256));
    component.form.controls.name.markAsTouched();
    fixture.detectChanges();
    await fixture.whenStable();

    const errors = fixture.nativeElement.querySelector('.org-create__errors');
    expect(errors?.textContent).toContain('cannot exceed 255 characters');
  });

  it('disables submit button when form is invalid', async () => {
    const { fixture } = await setup();
    const button = fixture.nativeElement.querySelector('.org-create__submit')!;

    expect(button.disabled).toBe(true);
  });

  it('enables submit button when form is valid', async () => {
    const { fixture } = await setup();
    const component = fixture.componentInstance;
    const button = fixture.nativeElement.querySelector('.org-create__submit')!;

    component.form.controls.name.setValue('Valid Org');
    fixture.detectChanges();
    await fixture.whenStable();

    expect(button.disabled).toBe(false);
  });

  it('sends POST request on submit and navigates to dashboard', async () => {
    const { fixture, controller } = await setup();
    const component = fixture.componentInstance;
    const navigateSpy = vi.spyOn(component['router'], 'navigate');

    component.form.controls.name.setValue('Test Org');
    fixture.detectChanges();

    const form = fixture.nativeElement.querySelector('form')!;
    form.dispatchEvent(new Event('submit'));
    fixture.detectChanges();

    const req = controller.expectOne('/backend/api/organizations');
    expect(req.request.method).toBe('POST');
    expect(req.request.body).toEqual({ name: 'Test Org' });

    req.flush({ id: 'uuid', name: 'Test Org', createdAt: '2026-01-01T00:00:00+00:00', updatedAt: '2026-01-01T00:00:00+00:00' });
    fixture.detectChanges();
    await fixture.whenStable();

    expect(navigateSpy).toHaveBeenCalledWith(['/dashboard']);
    controller.verify();
  });

  it('shows error message on failed submission', async () => {
    const { fixture, controller } = await setup();
    const component = fixture.componentInstance;

    component.form.controls.name.setValue('Test Org');
    fixture.detectChanges();

    const form = fixture.nativeElement.querySelector('form')!;
    form.dispatchEvent(new Event('submit'));
    fixture.detectChanges();

    const req = controller.expectOne('/backend/api/organizations');
    req.flush({}, { status: 422, statusText: 'Unprocessable Entity' });
    fixture.detectChanges();
    await fixture.whenStable();

    const error = fixture.nativeElement.querySelector('.org-create__error');
    expect(error?.textContent).toContain('Failed to create organization');
    controller.verify();
  });
});
