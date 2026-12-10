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
 * 变更的脱敏来源。不返回来源 Space（能反查到具体用户）
 *
 * @method string getDomain() 获取来源的领域标识（脱敏）
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDomain(string $Domain) 设置来源的领域标识（脱敏）
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getTopic() 获取来源的主题标识（脱敏）
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTopic(string $Topic) 设置来源的主题标识（脱敏）
注意：此字段可能返回 null，表示取不到有效值。
 */
class MemoryEvolutionSource extends AbstractModel
{
    /**
     * @var string 来源的领域标识（脱敏）
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Domain;

    /**
     * @var string 来源的主题标识（脱敏）
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Topic;

    /**
     * @param string $Domain 来源的领域标识（脱敏）
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Topic 来源的主题标识（脱敏）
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
        if (array_key_exists("Domain",$param) and $param["Domain"] !== null) {
            $this->Domain = $param["Domain"];
        }

        if (array_key_exists("Topic",$param) and $param["Topic"] !== null) {
            $this->Topic = $param["Topic"];
        }
    }
}
