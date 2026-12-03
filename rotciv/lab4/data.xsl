<?xml version="1.0" encoding="UTF-8"?>
<xsl:stylesheet version="1.0" xmlns:xsl="http://www.w3.org/1999/XSL/Transform">

    <xsl:template match="/">
        <html>
        <head>
            <title>Employee Details</title>
        </head>
        <body>
            <h2>Lab Activity 4</h2>
            
            <table border="1" cellspacing="0" cellpadding="5">
                <tr>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Age</th>
                </tr>
                
                <xsl:for-each select="Data/Names">
                    <tr>
                        <td><xsl:value-of select="First_Name"/></td>
                        <td><xsl:value-of select="Last_Name"/></td>
                        <xsl:variable name="age" select="Age"/>
                        <xsl:choose>
                            <xsl:when test="$age &gt; 50">
                                <td bgcolor="red"><xsl:value-of select="$age"/></td>
                            </xsl:when>
                            <xsl:when test="$age &lt; 30">
                                <td bgcolor="green"><xsl:value-of select="$age"/></td>
                            </xsl:when>
                            <xsl:otherwise>
                                <td><xsl:value-of select="$age"/></td>
                            </xsl:otherwise>
                        </xsl:choose>
                    </tr>
                </xsl:for-each>
            </table>

        </body>
        </html>
    </xsl:template>

</xsl:stylesheet>
