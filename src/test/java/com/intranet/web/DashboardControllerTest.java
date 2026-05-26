package com.intranet.web;

import com.intranet.application.service.ChamadoService;
import com.intranet.application.service.FinanceiroService;
import com.intranet.application.service.RhService;
import com.intranet.application.service.VendaService;
import com.intranet.infrastructure.web.DashboardController;
import org.junit.jupiter.api.Test;
import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.boot.test.autoconfigure.web.servlet.WebMvcTest;
import org.springframework.boot.test.mock.mockito.MockBean;
import org.springframework.test.web.servlet.MockMvc;

import java.util.Collections;

import static org.mockito.Mockito.when;
import static org.springframework.test.web.servlet.request.MockMvcRequestBuilders.get;
import static org.springframework.test.web.servlet.result.MockMvcResultMatchers.jsonPath;
import static org.springframework.test.web.servlet.result.MockMvcResultMatchers.status;

@WebMvcTest(controllers = DashboardController.class)
public class DashboardControllerTest {

    @Autowired
    private MockMvc mockMvc;

    @MockBean
    private ChamadoService chamadoService;

    @MockBean
    private FinanceiroService financeiroService;

    @MockBean
    private RhService rhService;

    @MockBean
    private VendaService vendaService;

    @Test
    public void deveRetornarEstatisticasComSucesso() throws Exception {
        when(chamadoService.listarTodos()).thenReturn(Collections.emptyList());
        when(rhService.listarTodas()).thenReturn(Collections.emptyList());
        when(financeiroService.listarTodos()).thenReturn(Collections.emptyList());
        when(vendaService.listarTodas()).thenReturn(Collections.emptyList());

        mockMvc.perform(get("/api/dashboard/stats"))
                .andExpect(status().isOk())
                .andExpect(jsonPath("$.serviceDeskActive").value(0))
                .andExpect(jsonPath("$.rhPending").value(0))
                .andExpect(jsonPath("$.financeiroPending").value(0))
                .andExpect(jsonPath("$.vendasCount").value(0))
                .andExpect(jsonPath("$.vendasTotalValor").value(0.0));
    }
}
