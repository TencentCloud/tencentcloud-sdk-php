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
namespace TencentCloud\Cngw\V20230418\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 路由 Host 维度证书状态
 *
 * @method string getHost() 获取<p>域名</p>
 * @method void setHost(string $Host) 设置<p>域名</p>
 * @method string getStatus() 获取<p>证书状态</p>
 * @method void setStatus(string $Status) 设置<p>证书状态</p>
 * @method string getCertId() 获取<p>证书 ID</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setCertId(string $CertId) 设置<p>证书 ID</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getCertSource() 获取<p>证书来源：ssl=可跳 / native=不可跳</p>
 * @method void setCertSource(string $CertSource) 设置<p>证书来源：ssl=可跳 / native=不可跳</p>
 */
class HostCertStatus extends AbstractModel
{
    /**
     * @var string <p>域名</p>
     */
    public $Host;

    /**
     * @var string <p>证书状态</p>
     */
    public $Status;

    /**
     * @var string <p>证书 ID</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $CertId;

    /**
     * @var string <p>证书来源：ssl=可跳 / native=不可跳</p>
     */
    public $CertSource;

    /**
     * @param string $Host <p>域名</p>
     * @param string $Status <p>证书状态</p>
     * @param string $CertId <p>证书 ID</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $CertSource <p>证书来源：ssl=可跳 / native=不可跳</p>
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
        if (array_key_exists("Host",$param) and $param["Host"] !== null) {
            $this->Host = $param["Host"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("CertId",$param) and $param["CertId"] !== null) {
            $this->CertId = $param["CertId"];
        }

        if (array_key_exists("CertSource",$param) and $param["CertSource"] !== null) {
            $this->CertSource = $param["CertSource"];
        }
    }
}
