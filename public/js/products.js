document.querySelectorAll('.category-btn').forEach(button => {
    button.addEventListener('click', () => {
        const slug = button.dataset.slug;

        fetch(`/products/filter?category=${slug}`)
            .then(response => response.json())
            .then(books => {
                const container = document.getElementById('books');
                container.innerHTML = '';

                books.forEach(book => {
                    container.innerHTML += `
                        <div>
                            <h3>${book.title}</h3>
                            <p>${book.price}</p>
                        </div>
                    `;
                });
            });
    });
});
