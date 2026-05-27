package com.intranet.infrastructure.web;

import com.intranet.application.service.PontoService;
import com.intranet.domain.model.Ponto;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping("/api/pontos")
@CrossOrigin(origins = "http://localhost:3000")
public class PontoController {

    private final PontoService pontoService;

    public PontoController(PontoService pontoService) {
        this.pontoService = pontoService;
    }

    @GetMapping("/me/{userName}")
    public Ponto getMeusPontos(@PathVariable String userName) {
        return pontoService.getPontosPorUsuario(userName);
    }

    @GetMapping("/ranking")
    public List<Ponto> getRanking() {
        return pontoService.getRanking();
    }
}
