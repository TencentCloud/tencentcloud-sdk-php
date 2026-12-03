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
 * 跨账号 CLS 拉取的公共配置（PullMode / 账号配置 / 地域）
 *
 * @method string getPullMode() 获取拉取模式
 * @method void setPullMode(string $PullMode) 设置拉取模式
 * @method CrossAccountConfig getCrossAccountConfig() 获取跨账号拉取配置 【后端校验】 PullMode == `CROSS_ACCOUNT` 时必填
 * @method void setCrossAccountConfig(CrossAccountConfig $CrossAccountConfig) 设置跨账号拉取配置 【后端校验】 PullMode == `CROSS_ACCOUNT` 时必填
 * @method string getRegion() 获取跨账号拉取的 CLS 地域
 * @method void setRegion(string $Region) 设置跨账号拉取的 CLS 地域
 */
class UserLogConfig extends AbstractModel
{
    /**
     * @var string 拉取模式
     */
    public $PullMode;

    /**
     * @var CrossAccountConfig 跨账号拉取配置 【后端校验】 PullMode == `CROSS_ACCOUNT` 时必填
     */
    public $CrossAccountConfig;

    /**
     * @var string 跨账号拉取的 CLS 地域
     */
    public $Region;

    /**
     * @param string $PullMode 拉取模式
     * @param CrossAccountConfig $CrossAccountConfig 跨账号拉取配置 【后端校验】 PullMode == `CROSS_ACCOUNT` 时必填
     * @param string $Region 跨账号拉取的 CLS 地域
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
        if (array_key_exists("PullMode",$param) and $param["PullMode"] !== null) {
            $this->PullMode = $param["PullMode"];
        }

        if (array_key_exists("CrossAccountConfig",$param) and $param["CrossAccountConfig"] !== null) {
            $this->CrossAccountConfig = new CrossAccountConfig();
            $this->CrossAccountConfig->deserialize($param["CrossAccountConfig"]);
        }

        if (array_key_exists("Region",$param) and $param["Region"] !== null) {
            $this->Region = $param["Region"];
        }
    }
}
