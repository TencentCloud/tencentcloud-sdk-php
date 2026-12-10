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
 * 一个冲突组
 *
 * @method string getConflictGroupId() 获取<p>冲突组 ID，只在所属进化记录下有效</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setConflictGroupId(string $ConflictGroupId) 设置<p>冲突组 ID，只在所属进化记录下有效</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getPoint() 获取<p>冲突点</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setPoint(string $Point) 设置<p>冲突点</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getSideSet() 获取<p>冲突的各方</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setSideSet(array $SideSet) 设置<p>冲突的各方</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getDefaultCandidate() 获取<p>默认候选：SIDE_N 或 REJECT</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDefaultCandidate(string $DefaultCandidate) 设置<p>默认候选：SIDE_N 或 REJECT</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getChosenCandidate() 获取<p>已选候选：SIDE_N，或 REJECT（整组驳回，不发布任何一方）；空串表示还没选</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setChosenCandidate(string $ChosenCandidate) 设置<p>已选候选：SIDE_N，或 REJECT（整组驳回，不发布任何一方）；空串表示还没选</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method boolean getConfirmed() 获取<p>是否已确认。批准前所有未被驳回的变更下的冲突组都必须已确认</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setConfirmed(boolean $Confirmed) 设置<p>是否已确认。批准前所有未被驳回的变更下的冲突组都必须已确认</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class MemoryEvolutionConflict extends AbstractModel
{
    /**
     * @var string <p>冲突组 ID，只在所属进化记录下有效</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ConflictGroupId;

    /**
     * @var string <p>冲突点</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Point;

    /**
     * @var array <p>冲突的各方</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $SideSet;

    /**
     * @var string <p>默认候选：SIDE_N 或 REJECT</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $DefaultCandidate;

    /**
     * @var string <p>已选候选：SIDE_N，或 REJECT（整组驳回，不发布任何一方）；空串表示还没选</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ChosenCandidate;

    /**
     * @var boolean <p>是否已确认。批准前所有未被驳回的变更下的冲突组都必须已确认</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Confirmed;

    /**
     * @param string $ConflictGroupId <p>冲突组 ID，只在所属进化记录下有效</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Point <p>冲突点</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $SideSet <p>冲突的各方</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $DefaultCandidate <p>默认候选：SIDE_N 或 REJECT</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $ChosenCandidate <p>已选候选：SIDE_N，或 REJECT（整组驳回，不发布任何一方）；空串表示还没选</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param boolean $Confirmed <p>是否已确认。批准前所有未被驳回的变更下的冲突组都必须已确认</p>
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

        if (array_key_exists("Point",$param) and $param["Point"] !== null) {
            $this->Point = $param["Point"];
        }

        if (array_key_exists("SideSet",$param) and $param["SideSet"] !== null) {
            $this->SideSet = [];
            foreach ($param["SideSet"] as $key => $value){
                $obj = new MemoryEvolutionSide();
                $obj->deserialize($value);
                array_push($this->SideSet, $obj);
            }
        }

        if (array_key_exists("DefaultCandidate",$param) and $param["DefaultCandidate"] !== null) {
            $this->DefaultCandidate = $param["DefaultCandidate"];
        }

        if (array_key_exists("ChosenCandidate",$param) and $param["ChosenCandidate"] !== null) {
            $this->ChosenCandidate = $param["ChosenCandidate"];
        }

        if (array_key_exists("Confirmed",$param) and $param["Confirmed"] !== null) {
            $this->Confirmed = $param["Confirmed"];
        }
    }
}
