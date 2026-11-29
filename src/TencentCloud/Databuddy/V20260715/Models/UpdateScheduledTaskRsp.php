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
 * 更新定时任务响应
 *
 * @method ScheduledTaskDetail getTask() 获取<p>定时任务</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTask(ScheduledTaskDetail $Task) 设置<p>定时任务</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class UpdateScheduledTaskRsp extends AbstractModel
{
    /**
     * @var ScheduledTaskDetail <p>定时任务</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Task;

    /**
     * @param ScheduledTaskDetail $Task <p>定时任务</p>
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
        if (array_key_exists("Task",$param) and $param["Task"] !== null) {
            $this->Task = new ScheduledTaskDetail();
            $this->Task->deserialize($param["Task"]);
        }
    }
}
