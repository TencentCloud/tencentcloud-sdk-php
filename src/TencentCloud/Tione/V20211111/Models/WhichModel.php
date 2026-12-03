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
namespace TencentCloud\Tione\V20211111\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 使用WhichModel来指定是哪个任务评测的第几个模型（因为多个任务可能评了同一个模型，被当作不同模型对待——见需求单评论）https://tapd.woa.com/tapd_fe/20421924/story/detail/1020421924118674103
 *
 * @method string getTaskId() 获取指定选的这个模型是哪个任务评测的
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTaskId(string $TaskId) 设置指定选的这个模型是哪个任务评测的
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getModelIndex() 获取指定选的这个模型是这个任务评测的第几个模型
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setModelIndex(integer $ModelIndex) 设置指定选的这个模型是这个任务评测的第几个模型
注意：此字段可能返回 null，表示取不到有效值。
 */
class WhichModel extends AbstractModel
{
    /**
     * @var string 指定选的这个模型是哪个任务评测的
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $TaskId;

    /**
     * @var integer 指定选的这个模型是这个任务评测的第几个模型
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ModelIndex;

    /**
     * @param string $TaskId 指定选的这个模型是哪个任务评测的
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $ModelIndex 指定选的这个模型是这个任务评测的第几个模型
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
        if (array_key_exists("TaskId",$param) and $param["TaskId"] !== null) {
            $this->TaskId = $param["TaskId"];
        }

        if (array_key_exists("ModelIndex",$param) and $param["ModelIndex"] !== null) {
            $this->ModelIndex = $param["ModelIndex"];
        }
    }
}
