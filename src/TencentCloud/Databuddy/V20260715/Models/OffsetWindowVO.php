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
namespace TencentCloud\Databuddy\V20260715\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 偏移窗口
 *
 * @method string getOffsetWindowValue() 获取偏移窗口值
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setOffsetWindowValue(string $OffsetWindowValue) 设置偏移窗口值
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getOffsetWindowUnit() 获取时间单位: 1-NANOSECOND 2-MICROSECOND 3-MILLISECOND 4-SECOND 5-MINUTE 6-HOUR 7-DAY 8-WEEK 9-MONTH 10-QUARTER 11-YEAR -999-UNKNOW
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setOffsetWindowUnit(integer $OffsetWindowUnit) 设置时间单位: 1-NANOSECOND 2-MICROSECOND 3-MILLISECOND 4-SECOND 5-MINUTE 6-HOUR 7-DAY 8-WEEK 9-MONTH 10-QUARTER 11-YEAR -999-UNKNOW
注意：此字段可能返回 null，表示取不到有效值。
 */
class OffsetWindowVO extends AbstractModel
{
    /**
     * @var string 偏移窗口值
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $OffsetWindowValue;

    /**
     * @var integer 时间单位: 1-NANOSECOND 2-MICROSECOND 3-MILLISECOND 4-SECOND 5-MINUTE 6-HOUR 7-DAY 8-WEEK 9-MONTH 10-QUARTER 11-YEAR -999-UNKNOW
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $OffsetWindowUnit;

    /**
     * @param string $OffsetWindowValue 偏移窗口值
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $OffsetWindowUnit 时间单位: 1-NANOSECOND 2-MICROSECOND 3-MILLISECOND 4-SECOND 5-MINUTE 6-HOUR 7-DAY 8-WEEK 9-MONTH 10-QUARTER 11-YEAR -999-UNKNOW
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
        if (array_key_exists("OffsetWindowValue",$param) and $param["OffsetWindowValue"] !== null) {
            $this->OffsetWindowValue = $param["OffsetWindowValue"];
        }

        if (array_key_exists("OffsetWindowUnit",$param) and $param["OffsetWindowUnit"] !== null) {
            $this->OffsetWindowUnit = $param["OffsetWindowUnit"];
        }
    }
}
