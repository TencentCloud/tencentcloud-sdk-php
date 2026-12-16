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
 * 一条会话级专家声明
 *
 * @method string getId() 获取专家标识（必填）
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setId(string $Id) 设置专家标识（必填）
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getSource() 获取专家来源：market（市场/内置）| custom（本企业自建），空=market
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setSource(string $Source) 设置专家来源：market（市场/内置）| custom（本企业自建），空=market
注意：此字段可能返回 null，表示取不到有效值。
 */
class SessionConfigExpert extends AbstractModel
{
    /**
     * @var string 专家标识（必填）
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Id;

    /**
     * @var string 专家来源：market（市场/内置）| custom（本企业自建），空=market
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Source;

    /**
     * @param string $Id 专家标识（必填）
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Source 专家来源：market（市场/内置）| custom（本企业自建），空=market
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
        if (array_key_exists("Id",$param) and $param["Id"] !== null) {
            $this->Id = $param["Id"];
        }

        if (array_key_exists("Source",$param) and $param["Source"] !== null) {
            $this->Source = $param["Source"];
        }
    }
}
