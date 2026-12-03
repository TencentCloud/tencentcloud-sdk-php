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
namespace TencentCloud\Dlc\V20210125\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 数据治理资源配置项
 *
 * @method integer getParallelism() 获取<p>当为TCLake优化资源时，优化任务的并行度</p>
 * @method void setParallelism(integer $Parallelism) 设置<p>当为TCLake优化资源时，优化任务的并行度</p>
 */
class ResourceConf extends AbstractModel
{
    /**
     * @var integer <p>当为TCLake优化资源时，优化任务的并行度</p>
     */
    public $Parallelism;

    /**
     * @param integer $Parallelism <p>当为TCLake优化资源时，优化任务的并行度</p>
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
        if (array_key_exists("Parallelism",$param) and $param["Parallelism"] !== null) {
            $this->Parallelism = $param["Parallelism"];
        }
    }
}
