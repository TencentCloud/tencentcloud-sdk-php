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
namespace TencentCloud\Wedata\V20250806\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 工作流级统一重试模式
 *
 * @method string getMode() 获取<p>任务重试模式</p><p>枚举值：</p><ul><li>FAILURE： 失败自动重试</li><li>NONE： 从不重试</li></ul><p>默认值：FAILURE</p><p>大小写不敏感</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setMode(string $Mode) 设置<p>任务重试模式</p><p>枚举值：</p><ul><li>FAILURE： 失败自动重试</li><li>NONE： 从不重试</li></ul><p>默认值：FAILURE</p><p>大小写不敏感</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class WorkflowRetryConfig extends AbstractModel
{
    /**
     * @var string <p>任务重试模式</p><p>枚举值：</p><ul><li>FAILURE： 失败自动重试</li><li>NONE： 从不重试</li></ul><p>默认值：FAILURE</p><p>大小写不敏感</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Mode;

    /**
     * @param string $Mode <p>任务重试模式</p><p>枚举值：</p><ul><li>FAILURE： 失败自动重试</li><li>NONE： 从不重试</li></ul><p>默认值：FAILURE</p><p>大小写不敏感</p>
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
        if (array_key_exists("Mode",$param) and $param["Mode"] !== null) {
            $this->Mode = $param["Mode"];
        }
    }
}
