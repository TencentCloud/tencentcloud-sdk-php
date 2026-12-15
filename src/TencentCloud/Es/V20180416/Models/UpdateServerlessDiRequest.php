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
namespace TencentCloud\Es\V20180416\Models;
use TencentCloud\Common\AbstractModel;

/**
 * UpdateServerlessDi请求参数结构体
 *
 * @method string getDiId() 获取数据接入id
 * @method void setDiId(string $DiId) 设置数据接入id
 * @method DiSourceCvm getDiSourceCvm() 获取变更cvm数据源配置
 * @method void setDiSourceCvm(DiSourceCvm $DiSourceCvm) 设置变更cvm数据源配置
 * @method DiSourceTke getDiSourceTke() 获取变更tke数据源配置
 * @method void setDiSourceTke(DiSourceTke $DiSourceTke) 设置变更tke数据源配置
 * @method DiSinkServerless getDiSinkServerless() 获取目的端serverless
 * @method void setDiSinkServerless(DiSinkServerless $DiSinkServerless) 设置目的端serverless
 * @method string getServerlessId() 获取目的端serverless索引id
 * @method void setServerlessId(string $ServerlessId) 设置目的端serverless索引id
 */
class UpdateServerlessDiRequest extends AbstractModel
{
    /**
     * @var string 数据接入id
     */
    public $DiId;

    /**
     * @var DiSourceCvm 变更cvm数据源配置
     */
    public $DiSourceCvm;

    /**
     * @var DiSourceTke 变更tke数据源配置
     */
    public $DiSourceTke;

    /**
     * @var DiSinkServerless 目的端serverless
     */
    public $DiSinkServerless;

    /**
     * @var string 目的端serverless索引id
     */
    public $ServerlessId;

    /**
     * @param string $DiId 数据接入id
     * @param DiSourceCvm $DiSourceCvm 变更cvm数据源配置
     * @param DiSourceTke $DiSourceTke 变更tke数据源配置
     * @param DiSinkServerless $DiSinkServerless 目的端serverless
     * @param string $ServerlessId 目的端serverless索引id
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
        if (array_key_exists("DiId",$param) and $param["DiId"] !== null) {
            $this->DiId = $param["DiId"];
        }

        if (array_key_exists("DiSourceCvm",$param) and $param["DiSourceCvm"] !== null) {
            $this->DiSourceCvm = new DiSourceCvm();
            $this->DiSourceCvm->deserialize($param["DiSourceCvm"]);
        }

        if (array_key_exists("DiSourceTke",$param) and $param["DiSourceTke"] !== null) {
            $this->DiSourceTke = new DiSourceTke();
            $this->DiSourceTke->deserialize($param["DiSourceTke"]);
        }

        if (array_key_exists("DiSinkServerless",$param) and $param["DiSinkServerless"] !== null) {
            $this->DiSinkServerless = new DiSinkServerless();
            $this->DiSinkServerless->deserialize($param["DiSinkServerless"]);
        }

        if (array_key_exists("ServerlessId",$param) and $param["ServerlessId"] !== null) {
            $this->ServerlessId = $param["ServerlessId"];
        }
    }
}
