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
 * 规格模版
 *
 * @method string getName() 获取规格模版名称
 * @method void setName(string $Name) 设置规格模版名称
 * @method float getCpu() 获取默认取值1.0，范围0.0-10000.0，步长为0.1
 * @method void setCpu(float $Cpu) 设置默认取值1.0，范围0.0-10000.0，步长为0.1
 * @method float getMemory() 获取单位G，默认取值1.00，范围0.25-1024000.00，步长为0.25
 * @method void setMemory(float $Memory) 设置单位G，默认取值1.00，范围0.25-1024000.00，步长为0.25
 * @method string getId() 获取规格模版id，新增可不传，修改必传
 * @method void setId(string $Id) 设置规格模版id，新增可不传，修改必传
 * @method string getGpuType() 获取卡型号
 * @method void setGpuType(string $GpuType) 设置卡型号
 * @method float getGpu() 获取默认取值0.0，范围0.0-1025，步长为0.1（取值在0-1之间时）和1（取值大于等于1时）
 * @method void setGpu(float $Gpu) 设置默认取值0.0，范围0.0-1025，步长为0.1（取值在0-1之间时）和1（取值大于等于1时）
 * @method boolean getAvailable() 获取规格模版是否资源充足
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setAvailable(boolean $Available) 设置规格模版是否资源充足
注意：此字段可能返回 null，表示取不到有效值。
 */
class SpecTemp extends AbstractModel
{
    /**
     * @var string 规格模版名称
     */
    public $Name;

    /**
     * @var float 默认取值1.0，范围0.0-10000.0，步长为0.1
     */
    public $Cpu;

    /**
     * @var float 单位G，默认取值1.00，范围0.25-1024000.00，步长为0.25
     */
    public $Memory;

    /**
     * @var string 规格模版id，新增可不传，修改必传
     */
    public $Id;

    /**
     * @var string 卡型号
     */
    public $GpuType;

    /**
     * @var float 默认取值0.0，范围0.0-1025，步长为0.1（取值在0-1之间时）和1（取值大于等于1时）
     */
    public $Gpu;

    /**
     * @var boolean 规格模版是否资源充足
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Available;

    /**
     * @param string $Name 规格模版名称
     * @param float $Cpu 默认取值1.0，范围0.0-10000.0，步长为0.1
     * @param float $Memory 单位G，默认取值1.00，范围0.25-1024000.00，步长为0.25
     * @param string $Id 规格模版id，新增可不传，修改必传
     * @param string $GpuType 卡型号
     * @param float $Gpu 默认取值0.0，范围0.0-1025，步长为0.1（取值在0-1之间时）和1（取值大于等于1时）
     * @param boolean $Available 规格模版是否资源充足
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
        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Cpu",$param) and $param["Cpu"] !== null) {
            $this->Cpu = $param["Cpu"];
        }

        if (array_key_exists("Memory",$param) and $param["Memory"] !== null) {
            $this->Memory = $param["Memory"];
        }

        if (array_key_exists("Id",$param) and $param["Id"] !== null) {
            $this->Id = $param["Id"];
        }

        if (array_key_exists("GpuType",$param) and $param["GpuType"] !== null) {
            $this->GpuType = $param["GpuType"];
        }

        if (array_key_exists("Gpu",$param) and $param["Gpu"] !== null) {
            $this->Gpu = $param["Gpu"];
        }

        if (array_key_exists("Available",$param) and $param["Available"] !== null) {
            $this->Available = $param["Available"];
        }
    }
}
