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
namespace TencentCloud\Workbuddyenterprise\V20260709\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 一条会话级 Skill 声明
 *
 * @method string getType() 获取资源来源：builtin（平台内置/市场）| custom（本企业自建）
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setType(string $Type) 设置资源来源：builtin（平台内置/市场）| custom（本企业自建）
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getId() 获取资源标识（必填）
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setId(string $Id) 设置资源标识（必填）
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getVersion() 获取期望版本（可选，空=最新可用）
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setVersion(string $Version) 设置期望版本（可选，空=最新可用）
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getAuthEnterpriseId() 获取授权方企业 ID（仅 authorized 使用，本期保留字段）
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setAuthEnterpriseId(string $AuthEnterpriseId) 设置授权方企业 ID（仅 authorized 使用，本期保留字段）
注意：此字段可能返回 null，表示取不到有效值。
 */
class SessionConfigSkill extends AbstractModel
{
    /**
     * @var string 资源来源：builtin（平台内置/市场）| custom（本企业自建）
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Type;

    /**
     * @var string 资源标识（必填）
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Id;

    /**
     * @var string 期望版本（可选，空=最新可用）
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Version;

    /**
     * @var string 授权方企业 ID（仅 authorized 使用，本期保留字段）
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $AuthEnterpriseId;

    /**
     * @param string $Type 资源来源：builtin（平台内置/市场）| custom（本企业自建）
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Id 资源标识（必填）
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Version 期望版本（可选，空=最新可用）
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $AuthEnterpriseId 授权方企业 ID（仅 authorized 使用，本期保留字段）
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
        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }

        if (array_key_exists("Id",$param) and $param["Id"] !== null) {
            $this->Id = $param["Id"];
        }

        if (array_key_exists("Version",$param) and $param["Version"] !== null) {
            $this->Version = $param["Version"];
        }

        if (array_key_exists("AuthEnterpriseId",$param) and $param["AuthEnterpriseId"] !== null) {
            $this->AuthEnterpriseId = $param["AuthEnterpriseId"];
        }
    }
}
