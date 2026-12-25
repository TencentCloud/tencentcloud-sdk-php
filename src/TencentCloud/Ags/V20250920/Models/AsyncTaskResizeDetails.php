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
namespace TencentCloud\Ags\V20250920\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 变配异步任务详情
 *
 * @method boolean getPreserveMemory() 获取<p>是否保留进程内存。当前仅支持 false，恢复后需重新启动业务进程。</p>
 * @method void setPreserveMemory(boolean $PreserveMemory) 设置<p>是否保留进程内存。当前仅支持 false，恢复后需重新启动业务进程。</p>
 * @method ResizeResources getSourceResources() 获取<p>本次变配前的主容器规格。</p>
 * @method void setSourceResources(ResizeResources $SourceResources) 设置<p>本次变配前的主容器规格。</p>
 * @method ResizeResources getTargetResources() 获取<p>本次变配请求指定的主容器目标规格。</p>
 * @method void setTargetResources(ResizeResources $TargetResources) 设置<p>本次变配请求指定的主容器目标规格。</p>
 */
class AsyncTaskResizeDetails extends AbstractModel
{
    /**
     * @var boolean <p>是否保留进程内存。当前仅支持 false，恢复后需重新启动业务进程。</p>
     */
    public $PreserveMemory;

    /**
     * @var ResizeResources <p>本次变配前的主容器规格。</p>
     */
    public $SourceResources;

    /**
     * @var ResizeResources <p>本次变配请求指定的主容器目标规格。</p>
     */
    public $TargetResources;

    /**
     * @param boolean $PreserveMemory <p>是否保留进程内存。当前仅支持 false，恢复后需重新启动业务进程。</p>
     * @param ResizeResources $SourceResources <p>本次变配前的主容器规格。</p>
     * @param ResizeResources $TargetResources <p>本次变配请求指定的主容器目标规格。</p>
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
        if (array_key_exists("PreserveMemory",$param) and $param["PreserveMemory"] !== null) {
            $this->PreserveMemory = $param["PreserveMemory"];
        }

        if (array_key_exists("SourceResources",$param) and $param["SourceResources"] !== null) {
            $this->SourceResources = new ResizeResources();
            $this->SourceResources->deserialize($param["SourceResources"]);
        }

        if (array_key_exists("TargetResources",$param) and $param["TargetResources"] !== null) {
            $this->TargetResources = new ResizeResources();
            $this->TargetResources->deserialize($param["TargetResources"]);
        }
    }
}
