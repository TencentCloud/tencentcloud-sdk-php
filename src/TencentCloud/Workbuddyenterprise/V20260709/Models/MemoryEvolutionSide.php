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
 * 冲突的一方
 *
 * @method string getCandidate() 获取候选值：SIDE_1 / SIDE_2 / …
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setCandidate(string $Candidate) 设置候选值：SIDE_1 / SIDE_2 / …
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getStatement() 获取这一方的陈述
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setStatement(string $Statement) 设置这一方的陈述
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getSupportCount() 获取支持这一方的人数
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setSupportCount(integer $SupportCount) 设置支持这一方的人数
注意：此字段可能返回 null，表示取不到有效值。
 */
class MemoryEvolutionSide extends AbstractModel
{
    /**
     * @var string 候选值：SIDE_1 / SIDE_2 / …
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Candidate;

    /**
     * @var string 这一方的陈述
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Statement;

    /**
     * @var integer 支持这一方的人数
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $SupportCount;

    /**
     * @param string $Candidate 候选值：SIDE_1 / SIDE_2 / …
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Statement 这一方的陈述
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $SupportCount 支持这一方的人数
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
        if (array_key_exists("Candidate",$param) and $param["Candidate"] !== null) {
            $this->Candidate = $param["Candidate"];
        }

        if (array_key_exists("Statement",$param) and $param["Statement"] !== null) {
            $this->Statement = $param["Statement"];
        }

        if (array_key_exists("SupportCount",$param) and $param["SupportCount"] !== null) {
            $this->SupportCount = $param["SupportCount"];
        }
    }
}
