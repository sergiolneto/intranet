package com.intranet.infrastructure.web;

import com.intranet.application.service.ChamadoService;
import com.intranet.application.service.FinanceiroService;
import com.intranet.application.service.RhService;
import com.intranet.application.service.VendaService;
import com.intranet.application.service.EstoqueService;
import com.intranet.domain.model.Venda;
import org.springframework.web.bind.annotation.*;

import java.util.HashMap;
import java.util.List;
import java.util.Map;

@RestController
@RequestMapping("/api/dashboard")
@CrossOrigin(origins = "http://localhost:3000")
public class DashboardController {

    private final ChamadoService chamadoService;
    private final FinanceiroService financeiroService;
    private final RhService rhService;
    private final VendaService vendaService;
    private final EstoqueService estoqueService;

    public DashboardController(ChamadoService chamadoService,
                               FinanceiroService financeiroService,
                               RhService rhService,
                               VendaService vendaService,
                               EstoqueService estoqueService) {
        this.chamadoService = chamadoService;
        this.financeiroService = financeiroService;
        this.rhService = rhService;
        this.vendaService = vendaService;
        this.estoqueService = estoqueService;
    }

    @GetMapping("/stats")
    public Map<String, Object> getStats() {
        long serviceDeskCount = chamadoService.listarTodos().stream()
                .filter(c -> !"Concluido".equalsIgnoreCase(c.getStatus()))
                .count();

        long rhCount = rhService.listarTodas().stream()
                .filter(r -> "Pendente".equalsIgnoreCase(r.getStatus()))
                .count();

        long financeiroCount = financeiroService.listarTodos().stream()
                .filter(f -> "Pendente".equalsIgnoreCase(f.getStatus()))
                .count();

        List<Venda> vendas = vendaService.listarTodas();
        long vendasCount = vendas.size();
        double vendasTotalValor = vendas.stream()
                .mapToDouble(Venda::getValor)
                .sum();

        long estoqueCount = estoqueService.listarTodos().size();

        Map<String, Object> stats = new HashMap<>();
        stats.put("serviceDeskActive", serviceDeskCount);
        stats.put("rhPending", rhCount);
        stats.put("financeiroPending", financeiroCount);
        stats.put("vendasCount", vendasCount);
        stats.put("vendasTotalValor", vendasTotalValor);
        stats.put("estoqueTotal", estoqueCount);

        return stats;
    }
}
