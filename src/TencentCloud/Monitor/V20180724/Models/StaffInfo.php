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
namespace TencentCloud\Monitor\V20180724\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 值班人员id组
 *
 * @method array getStaffIDs() 获取值班人员id组
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setStaffIDs(array $StaffIDs) 设置值班人员id组
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getShiftDays() 获取班次持续天数，仅 RotationType 为 custom 时生效，取值 1-365
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setShiftDays(integer $ShiftDays) 设置班次持续天数，仅 RotationType 为 custom 时生效，取值 1-365
注意：此字段可能返回 null，表示取不到有效值。
 */
class StaffInfo extends AbstractModel
{
    /**
     * @var array 值班人员id组
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $StaffIDs;

    /**
     * @var integer 班次持续天数，仅 RotationType 为 custom 时生效，取值 1-365
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ShiftDays;

    /**
     * @param array $StaffIDs 值班人员id组
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $ShiftDays 班次持续天数，仅 RotationType 为 custom 时生效，取值 1-365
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
        if (array_key_exists("StaffIDs",$param) and $param["StaffIDs"] !== null) {
            $this->StaffIDs = $param["StaffIDs"];
        }

        if (array_key_exists("ShiftDays",$param) and $param["ShiftDays"] !== null) {
            $this->ShiftDays = $param["ShiftDays"];
        }
    }
}
