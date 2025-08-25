import javax.swing.*;
import java.awt.*;
import java.io.*;
import java.net.*;
import org.json.*;

public class SNMPClient extends JFrame {

    public SNMPClient() {
        setTitle("SNMP Java Client");
        setSize(600, 400);
        setDefaultCloseOperation(EXIT_ON_CLOSE);

        JTabbedPane tabs = new JTabbedPane();

        tabs.add("System Group", createSystemTab());
        tabs.add("TCP Table", createTCPTab());
        tabs.add("ICMP Stats", createICMPTab());

        add(tabs);
        setVisible(true);
    }

    private JPanel createSystemTab() {
        JPanel panel = new JPanel(new BorderLayout());
        JTextArea output = new JTextArea();
        JButton fetch = new JButton("Get System Data");

        fetch.addActionListener(e -> {
            String json = sendHttpRequest("http://localhost/systemg.php");
            output.setText(formatJson(json));
        });

        panel.add(fetch, BorderLayout.NORTH);
        panel.add(new JScrollPane(output), BorderLayout.CENTER);
        return panel;
    }

    private JPanel createTCPTab() {
        JPanel panel = new JPanel(new BorderLayout());
        JTextArea output = new JTextArea();
        JButton fetch = new JButton("Get TCP Table");

        fetch.addActionListener(e -> {
            String json = sendHttpRequest("http://localhost/tcpcon.php");
            output.setText(formatJson(json));
        });

        panel.add(fetch, BorderLayout.NORTH);
        panel.add(new JScrollPane(output), BorderLayout.CENTER);
        return panel;
    }

    private JPanel createICMPTab() {
        JPanel panel = new JPanel(new BorderLayout());
        JTextArea output = new JTextArea();
        JButton fetch = new JButton("Get ICMP Statistics");

        fetch.addActionListener(e -> {
            String json = sendHttpRequest("http://localhost/icmp.php");
            output.setText(formatJson(json));
        });

        panel.add(fetch, BorderLayout.NORTH);
        panel.add(new JScrollPane(output), BorderLayout.CENTER);
        return panel;
    }

    private String sendHttpRequest(String urlStr) {
        StringBuilder sb = new StringBuilder();
        try {
            URL url = new URL(urlStr);
            HttpURLConnection con = (HttpURLConnection) url.openConnection();
            con.setRequestMethod("GET");

            BufferedReader in = new BufferedReader(
                new InputStreamReader(con.getInputStream())
            );
            String line;
            while ((line = in.readLine()) != null) {
                sb.append(line);
            }
            in.close();
        } catch (Exception e) {
            sb.append("Error: ").append(e.getMessage());
        }
        return sb.toString();
    }

    private String formatJson(String json) {
        try {
            if (json.trim().startsWith("[")) {
                JSONArray arr = new JSONArray(json);
                return arr.toString(4);
            } else {
                JSONObject obj = new JSONObject(json);
                return obj.toString(4);
            }
        } catch (JSONException e) {
            return "Invalid JSON: " + json;
        }
    }

    public static void main(String[] args) {
        new SNMPClient();
    }
}
