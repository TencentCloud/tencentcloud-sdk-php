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
namespace TencentCloud\Wedata\V20210820\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 过去七天（不算当天）表的热度值
 *
 * @method string getTableId() 获取<p>表ID</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTableId(string $TableId) 设置<p>表ID</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getDayTime() 获取<p>统计日期</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDayTime(string $DayTime) 设置<p>统计日期</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method float getHeat() 获取<p>表热度</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setHeat(float $Heat) 设置<p>表热度</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method float getMaxHeat() 获取<p>表热度最大值</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setMaxHeat(float $MaxHeat) 设置<p>表热度最大值</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class TableHeat extends AbstractModel
{
    /**
     * @var string <p>表ID</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $TableId;

    /**
     * @var string <p>统计日期</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $DayTime;

    /**
     * @var float <p>表热度</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Heat;

    /**
     * @var float <p>表热度最大值</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $MaxHeat;

    /**
     * @param string $TableId <p>表ID</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $DayTime <p>统计日期</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param float $Heat <p>表热度</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param float $MaxHeat <p>表热度最大值</p>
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
        if (array_key_exists("TableId",$param) and $param["TableId"] !== null) {
            $this->TableId = $param["TableId"];
        }

        if (array_key_exists("DayTime",$param) and $param["DayTime"] !== null) {
            $this->DayTime = $param["DayTime"];
        }

        if (array_key_exists("Heat",$param) and $param["Heat"] !== null) {
            $this->Heat = $param["Heat"];
        }

        if (array_key_exists("MaxHeat",$param) and $param["MaxHeat"] !== null) {
            $this->MaxHeat = $param["MaxHeat"];
        }
    }
}
