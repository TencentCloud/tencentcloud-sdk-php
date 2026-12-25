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
 * 自定义沙箱实例需要调整的 CPU 和内存规格配置。
- CPU 配置。例如 2 表示 2 核，2000m 表示 2000 毫核
- 内存配置。例如 4Gi 或 4096Mi
 *
 * @method string getCPU() 获取<p>沙箱实例主容器的 CPU 规格。可按核或毫核指定，例如 2 和 2000m 均表示 2 核。</p>
 * @method void setCPU(string $CPU) 设置<p>沙箱实例主容器的 CPU 规格。可按核或毫核指定，例如 2 和 2000m 均表示 2 核。</p>
 * @method string getMemory() 获取<p>沙箱实例主容器的内存规格。使用 Gi 或 Mi 指定，例如 4Gi 和 4096Mi 均表示 4 GiB。</p>
 * @method void setMemory(string $Memory) 设置<p>沙箱实例主容器的内存规格。使用 Gi 或 Mi 指定，例如 4Gi 和 4096Mi 均表示 4 GiB。</p>
 */
class ResizeResources extends AbstractModel
{
    /**
     * @var string <p>沙箱实例主容器的 CPU 规格。可按核或毫核指定，例如 2 和 2000m 均表示 2 核。</p>
     */
    public $CPU;

    /**
     * @var string <p>沙箱实例主容器的内存规格。使用 Gi 或 Mi 指定，例如 4Gi 和 4096Mi 均表示 4 GiB。</p>
     */
    public $Memory;

    /**
     * @param string $CPU <p>沙箱实例主容器的 CPU 规格。可按核或毫核指定，例如 2 和 2000m 均表示 2 核。</p>
     * @param string $Memory <p>沙箱实例主容器的内存规格。使用 Gi 或 Mi 指定，例如 4Gi 和 4096Mi 均表示 4 GiB。</p>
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
        if (array_key_exists("CPU",$param) and $param["CPU"] !== null) {
            $this->CPU = $param["CPU"];
        }

        if (array_key_exists("Memory",$param) and $param["Memory"] !== null) {
            $this->Memory = $param["Memory"];
        }
    }
}
