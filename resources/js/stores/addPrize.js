import { defineStore } from "pinia";

export const usePrizeData = defineStore("prizes", {
    state: () => ({
        prizes: [],
    }),
    actions: {
        addPrize(data) {
            this.prizes.push(data);
        },
        resetPrize() {
            this.prizes = [];
        },
    },
});
