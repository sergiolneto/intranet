package com.intranet.application.service;

import com.intranet.domain.model.Ponto;
import com.intranet.infrastructure.repository.PontoRepository;
import org.springframework.beans.factory.annotation.Value;
import org.springframework.stereotype.Service;

import java.time.LocalDateTime;
import java.time.format.DateTimeFormatter;
import java.util.List;

@Service
public class PontoService {

    private final PontoRepository repository;

    @Value("${features.modulo.gamificacao:true}")
    private boolean isEnabled;

    public PontoService(PontoRepository repository) {
        this.repository = repository;
    }

    public void adicionarPontos(String userName, int quantidade) {
        if (!isEnabled) return;

        Ponto ponto = repository.findByUserName(userName);
        if (ponto == null) {
            ponto = new Ponto();
            ponto.setUserName(userName);
            ponto.setTotalPontos(quantidade);
        } else {
            ponto.setTotalPontos(ponto.getTotalPontos() + quantidade);
        }
        ponto.setLastUpdate(LocalDateTime.now().format(DateTimeFormatter.ofPattern("dd/MM/yyyy HH:mm")));
        repository.save(ponto);
    }

    public Ponto getPontosPorUsuario(String userName) {
        Ponto p = repository.findByUserName(userName);
        if (p == null) {
            p = new Ponto();
            p.setUserName(userName);
            p.setTotalPontos(0);
        }
        return p;
    }

    public List<Ponto> getRanking() {
        return repository.findAll().stream()
                .sorted((a, b) -> b.getTotalPontos().compareTo(a.getTotalPontos()))
                .toList();
    }
}
