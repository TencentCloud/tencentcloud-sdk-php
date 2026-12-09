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
namespace TencentCloud\Makers\V20261113\Models;
use TencentCloud\Common\AbstractModel;

/**
 * RevealDatabaseCredential返回参数结构体
 *
 * @method string getDatabaseId() 获取<p>平台托管 PostgreSQL 的库 ID。</p><p>库 ID</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDatabaseId(string $DatabaseId) 设置<p>平台托管 PostgreSQL 的库 ID。</p><p>库 ID</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getScope() 获取<p>固定为 authenticator。</p><p>固定 authenticator</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setScope(string $Scope) 设置<p>固定为 authenticator。</p><p>固定 authenticator</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getPublishableKey() 获取<p>Data API 可公开密钥，以 pk_ 开头；没有时不返回。</p><p>pk_ 开头。台账里没有时不返回</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setPublishableKey(string $PublishableKey) 设置<p>Data API 可公开密钥，以 pk_ 开头；没有时不返回。</p><p>pk_ 开头。台账里没有时不返回</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getSecretKey() 获取<p>只在服务端使用，以 sk_ 开头；没有时不返回。</p><p>sk_ 开头。只能放服务端。台账里没有时不返回</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setSecretKey(string $SecretKey) 设置<p>只在服务端使用，以 sk_ 开头；没有时不返回。</p><p>sk_ 开头。只能放服务端。台账里没有时不返回</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getDataApiHost() 获取<p>Data API 主机名；不可用时不返回。</p><p>Data API 主机名</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDataApiHost(string $DataApiHost) 设置<p>Data API 主机名；不可用时不返回。</p><p>Data API 主机名</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getDataApiUrl() 获取<p>Data API 地址；不可用时不返回。</p><p>https://{DataApiHost}/rest/v1</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDataApiUrl(string $DataApiUrl) 设置<p>Data API 地址；不可用时不返回。</p><p>https://{DataApiHost}/rest/v1</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class RevealDatabaseCredentialResponse extends AbstractModel
{
    /**
     * @var string <p>平台托管 PostgreSQL 的库 ID。</p><p>库 ID</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $DatabaseId;

    /**
     * @var string <p>固定为 authenticator。</p><p>固定 authenticator</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Scope;

    /**
     * @var string <p>Data API 可公开密钥，以 pk_ 开头；没有时不返回。</p><p>pk_ 开头。台账里没有时不返回</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $PublishableKey;

    /**
     * @var string <p>只在服务端使用，以 sk_ 开头；没有时不返回。</p><p>sk_ 开头。只能放服务端。台账里没有时不返回</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $SecretKey;

    /**
     * @var string <p>Data API 主机名；不可用时不返回。</p><p>Data API 主机名</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $DataApiHost;

    /**
     * @var string <p>Data API 地址；不可用时不返回。</p><p>https://{DataApiHost}/rest/v1</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $DataApiUrl;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param string $DatabaseId <p>平台托管 PostgreSQL 的库 ID。</p><p>库 ID</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Scope <p>固定为 authenticator。</p><p>固定 authenticator</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $PublishableKey <p>Data API 可公开密钥，以 pk_ 开头；没有时不返回。</p><p>pk_ 开头。台账里没有时不返回</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $SecretKey <p>只在服务端使用，以 sk_ 开头；没有时不返回。</p><p>sk_ 开头。只能放服务端。台账里没有时不返回</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $DataApiHost <p>Data API 主机名；不可用时不返回。</p><p>Data API 主机名</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $DataApiUrl <p>Data API 地址；不可用时不返回。</p><p>https://{DataApiHost}/rest/v1</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $RequestId 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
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
        if (array_key_exists("DatabaseId",$param) and $param["DatabaseId"] !== null) {
            $this->DatabaseId = $param["DatabaseId"];
        }

        if (array_key_exists("Scope",$param) and $param["Scope"] !== null) {
            $this->Scope = $param["Scope"];
        }

        if (array_key_exists("PublishableKey",$param) and $param["PublishableKey"] !== null) {
            $this->PublishableKey = $param["PublishableKey"];
        }

        if (array_key_exists("SecretKey",$param) and $param["SecretKey"] !== null) {
            $this->SecretKey = $param["SecretKey"];
        }

        if (array_key_exists("DataApiHost",$param) and $param["DataApiHost"] !== null) {
            $this->DataApiHost = $param["DataApiHost"];
        }

        if (array_key_exists("DataApiUrl",$param) and $param["DataApiUrl"] !== null) {
            $this->DataApiUrl = $param["DataApiUrl"];
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
