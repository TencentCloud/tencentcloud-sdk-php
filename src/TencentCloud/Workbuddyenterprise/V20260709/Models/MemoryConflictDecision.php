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
 * 对一个冲突组的选择
 *
 * @method string getConflictGroupId() 获取冲突组 ID
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setConflictGroupId(string $ConflictGroupId) 设置冲突组 ID
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getCandidate() 获取选择：SIDE_N（N 为正整数），或 REJECT（整组驳回，不发布任何一方）
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setCandidate(string $Candidate) 设置选择：SIDE_N（N 为正整数），或 REJECT（整组驳回，不发布任何一方）
注意：此字段可能返回 null，表示取不到有效值。
 */
class MemoryConflictDecision extends AbstractModel
{
    /**
     * @var string 冲突组 ID
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ConflictGroupId;

    /**
     * @var string 选择：SIDE_N（N 为正整数），或 REJECT（整组驳回，不发布任何一方）
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Candidate;

    /**
     * @param string $ConflictGroupId 冲突组 ID
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Candidate 选择：SIDE_N（N 为正整数），或 REJECT（整组驳回，不发布任何一方）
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
        if (array_key_exists("ConflictGroupId",$param) and $param["ConflictGroupId"] !== null) {
            $this->ConflictGroupId = $param["ConflictGroupId"];
        }

        if (array_key_exists("Candidate",$param) and $param["Candidate"] !== null) {
            $this->Candidate = $param["Candidate"];
        }
    }
}
