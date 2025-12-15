// Btn Prev & Next
document.addEventListener("alpine:init", () => {
    Alpine.data("carousel", () => ({
        isAtStart: true,
        isAtEnd: false,

        init() {
            this.$refs.scrollContainer.addEventListener(
                "scroll",
                this.checkScroll.bind(this)
            );
            window.addEventListener("resize", this.checkScroll.bind(this));
            this.checkScroll();
        },

        checkScroll() {
            const container = this.$refs.scrollContainer;
            this.isAtStart = container.scrollLeft <= 10;
            this.isAtEnd =
                container.scrollLeft >=
                container.scrollWidth - container.clientWidth - 10;
        },

        scrollPrev() {
            const container = this.$refs.scrollContainer;
            container.scrollBy({
                left: -container.offsetWidth * 0.8,
                behavior: "smooth",
            });
        },

        scrollNext() {
            const container = this.$refs.scrollContainer;
            container.scrollBy({
                left: container.offsetWidth * 0.8,
                behavior: "smooth",
            });
        },
    }));
});
