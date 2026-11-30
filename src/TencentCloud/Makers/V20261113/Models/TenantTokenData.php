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
 * 子 API Token
 *
 * @method string getTokenId() 获取<p>Token ID</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTokenId(string $TokenId) 设置<p>Token ID</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getToken() 获取<p>Token 明文。沙箱里的 CLI 用它调 Token 网关</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setToken(string $Token) 设置<p>Token 明文。沙箱里的 CLI 用它调 Token 网关</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getName() 获取<p>Token 名称</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setName(string $Name) 设置<p>Token 名称</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getType() 获取<p>Token 类型，恒为 tenant</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setType(string $Type) 设置<p>Token 类型，恒为 tenant</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getActive() 获取<p>最近活跃时间，Unix 秒。从未使用时为空</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setActive(integer $Active) 设置<p>最近活跃时间，Unix 秒。从未使用时为空</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getExpired() 获取<p>过期时间，Unix 秒</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setExpired(integer $Expired) 设置<p>过期时间，Unix 秒</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getCreatedOn() 获取<p>创建时间</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setCreatedOn(string $CreatedOn) 设置<p>创建时间</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class TenantTokenData extends AbstractModel
{
    /**
     * @var string <p>Token ID</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $TokenId;

    /**
     * @var string <p>Token 明文。沙箱里的 CLI 用它调 Token 网关</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Token;

    /**
     * @var string <p>Token 名称</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Name;

    /**
     * @var string <p>Token 类型，恒为 tenant</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Type;

    /**
     * @var integer <p>最近活跃时间，Unix 秒。从未使用时为空</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Active;

    /**
     * @var integer <p>过期时间，Unix 秒</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Expired;

    /**
     * @var string <p>创建时间</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $CreatedOn;

    /**
     * @param string $TokenId <p>Token ID</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Token <p>Token 明文。沙箱里的 CLI 用它调 Token 网关</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Name <p>Token 名称</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Type <p>Token 类型，恒为 tenant</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $Active <p>最近活跃时间，Unix 秒。从未使用时为空</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $Expired <p>过期时间，Unix 秒</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $CreatedOn <p>创建时间</p>
注意：此字段可能返回 null，表示取不到有效值。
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
        if (array_key_exists("TokenId",$param) and $param["TokenId"] !== null) {
            $this->TokenId = $param["TokenId"];
        }

        if (array_key_exists("Token",$param) and $param["Token"] !== null) {
            $this->Token = $param["Token"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }

        if (array_key_exists("Active",$param) and $param["Active"] !== null) {
            $this->Active = $param["Active"];
        }

        if (array_key_exists("Expired",$param) and $param["Expired"] !== null) {
            $this->Expired = $param["Expired"];
        }

        if (array_key_exists("CreatedOn",$param) and $param["CreatedOn"] !== null) {
            $this->CreatedOn = $param["CreatedOn"];
        }
    }
}
