<?php
/*
 * Copyright (c) 2017-2025 Tencent. All Rights Reserved.
 *
 * Licensed under the Apache License, Version 2.0 (the "License");
 * you may not use this file except in compliance with the License.
 * You may obtain a copy of the License at
 *
 *    http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS,
 * WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 * See the License for the specific language governing permissions and
 * limitations under the License.
 */
namespace TencentCloud\Ocr\V20181119\Models;
use TencentCloud\Common\AbstractModel;

/**
 * VerifyBizLicenseEnterprise4请求参数结构体
 *
 * @method string getCreditCode() 获取<p>统一社会信用代码</p>
 * @method void setCreditCode(string $CreditCode) 设置<p>统一社会信用代码</p>
 * @method string getEntName() 获取<p>企业名称</p>
 * @method void setEntName(string $EntName) 设置<p>企业名称</p>
 * @method string getLrName() 获取<p>法人代表</p>
 * @method void setLrName(string $LrName) 设置<p>法人代表</p>
 * @method string getIdNum() 获取<p>注册登记证件号码</p>
 * @method void setIdNum(string $IdNum) 设置<p>注册登记证件号码</p>
 * @method string getEncryptedBody() 获取<p>请求体被加密后的密文（Base64 编码）。支持将 CreditCode、EntName、LrName、IdNum 中任意一个、多个或全部字段组成 JSON 后整包加密。启用加密时，本参数与 Encryption 均必填；已加密字段在外层传 &quot;&quot;，其余字段在外层传明文。不加密时无需传入。 示例值：/9j/cpA8uWgtLjDSY.....HmPx1Lt1A==</p>
 * @method void setEncryptedBody(string $EncryptedBody) 设置<p>请求体被加密后的密文（Base64 编码）。支持将 CreditCode、EntName、LrName、IdNum 中任意一个、多个或全部字段组成 JSON 后整包加密。启用加密时，本参数与 Encryption 均必填；已加密字段在外层传 &quot;&quot;，其余字段在外层传明文。不加密时无需传入。 示例值：/9j/cpA8uWgtLjDSY.....HmPx1Lt1A==</p>
 * @method Encryption getEncryption() 获取<p>敏感数据加密信息，具体结构见左侧链接。对四要素中任意一个、多个或全部字段进行加密时，本参数与 EncryptedBody 均必填；不加密时无需传入。</p>
 * @method void setEncryption(Encryption $Encryption) 设置<p>敏感数据加密信息，具体结构见左侧链接。对四要素中任意一个、多个或全部字段进行加密时，本参数与 EncryptedBody 均必填；不加密时无需传入。</p>
 */
class VerifyBizLicenseEnterprise4Request extends AbstractModel
{
    /**
     * @var string <p>统一社会信用代码</p>
     */
    public $CreditCode;

    /**
     * @var string <p>企业名称</p>
     */
    public $EntName;

    /**
     * @var string <p>法人代表</p>
     */
    public $LrName;

    /**
     * @var string <p>注册登记证件号码</p>
     */
    public $IdNum;

    /**
     * @var string <p>请求体被加密后的密文（Base64 编码）。支持将 CreditCode、EntName、LrName、IdNum 中任意一个、多个或全部字段组成 JSON 后整包加密。启用加密时，本参数与 Encryption 均必填；已加密字段在外层传 &quot;&quot;，其余字段在外层传明文。不加密时无需传入。 示例值：/9j/cpA8uWgtLjDSY.....HmPx1Lt1A==</p>
     */
    public $EncryptedBody;

    /**
     * @var Encryption <p>敏感数据加密信息，具体结构见左侧链接。对四要素中任意一个、多个或全部字段进行加密时，本参数与 EncryptedBody 均必填；不加密时无需传入。</p>
     */
    public $Encryption;

    /**
     * @param string $CreditCode <p>统一社会信用代码</p>
     * @param string $EntName <p>企业名称</p>
     * @param string $LrName <p>法人代表</p>
     * @param string $IdNum <p>注册登记证件号码</p>
     * @param string $EncryptedBody <p>请求体被加密后的密文（Base64 编码）。支持将 CreditCode、EntName、LrName、IdNum 中任意一个、多个或全部字段组成 JSON 后整包加密。启用加密时，本参数与 Encryption 均必填；已加密字段在外层传 &quot;&quot;，其余字段在外层传明文。不加密时无需传入。 示例值：/9j/cpA8uWgtLjDSY.....HmPx1Lt1A==</p>
     * @param Encryption $Encryption <p>敏感数据加密信息，具体结构见左侧链接。对四要素中任意一个、多个或全部字段进行加密时，本参数与 EncryptedBody 均必填；不加密时无需传入。</p>
     */
    function __construct()
    {

    }

    /**
     * For internal only. DO NOT USE IT.
     */
    public function deserialize($param)
    {
        if ($param === null) {
            return;
        }
        if (array_key_exists("CreditCode",$param) and $param["CreditCode"] !== null) {
            $this->CreditCode = $param["CreditCode"];
        }

        if (array_key_exists("EntName",$param) and $param["EntName"] !== null) {
            $this->EntName = $param["EntName"];
        }

        if (array_key_exists("LrName",$param) and $param["LrName"] !== null) {
            $this->LrName = $param["LrName"];
        }

        if (array_key_exists("IdNum",$param) and $param["IdNum"] !== null) {
            $this->IdNum = $param["IdNum"];
        }

        if (array_key_exists("EncryptedBody",$param) and $param["EncryptedBody"] !== null) {
            $this->EncryptedBody = $param["EncryptedBody"];
        }

        if (array_key_exists("Encryption",$param) and $param["Encryption"] !== null) {
            $this->Encryption = new Encryption();
            $this->Encryption->deserialize($param["Encryption"]);
        }
    }
}
