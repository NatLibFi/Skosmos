describe('Text direction', () => {
  it('Sets dir="rtl" on the html element for an RTL UI language (Arabic)', () => {
    cy.visit('/ar/')
    cy.get('html').should('have.attr', 'lang', 'ar')
    cy.get('html').should('have.attr', 'dir', 'rtl')
  })

  it('Sets dir="ltr" on the html element for an LTR UI language (English)', () => {
    cy.visit('/en/')
    cy.get('html').should('have.attr', 'lang', 'en')
    cy.get('html').should('have.attr', 'dir', 'ltr')
  })
})
