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
namespace TencentCloud\Emr\V20190103\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 周期任务
 *
 * @method integer getUnit() 获取<p>周期类型</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setUnit(integer $Unit) 设置<p>周期类型</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getDays() 获取<p>执行天数</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDays(array $Days) 设置<p>执行天数</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getTime() 获取<p>执行时间</p><p>参数格式：hh-mm-ss</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTime(string $Time) 设置<p>执行时间</p><p>参数格式：hh-mm-ss</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class Cycle extends AbstractModel
{
    /**
     * @var integer <p>周期类型</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Unit;

    /**
     * @var array <p>执行天数</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Days;

    /**
     * @var string <p>执行时间</p><p>参数格式：hh-mm-ss</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Time;

    /**
     * @param integer $Unit <p>周期类型</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $Days <p>执行天数</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Time <p>执行时间</p><p>参数格式：hh-mm-ss</p>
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
        if (array_key_exists("Unit",$param) and $param["Unit"] !== null) {
            $this->Unit = $param["Unit"];
        }

        if (array_key_exists("Days",$param) and $param["Days"] !== null) {
            $this->Days = $param["Days"];
        }

        if (array_key_exists("Time",$param) and $param["Time"] !== null) {
            $this->Time = $param["Time"];
        }
    }
}
