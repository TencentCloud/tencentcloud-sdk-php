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
namespace TencentCloud\Csip\V20221121\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 云资源配置检测单个账号参数配置
 *
 * @method integer getAppID() 获取<p>用户AppID</p>
 * @method void setAppID(integer $AppID) 设置<p>用户AppID</p>
 * @method string getParams() 获取<p>自定义配置参数信息</p>
 * @method void setParams(string $Params) 设置<p>自定义配置参数信息</p>
 * @method boolean getIsCustomized() 获取<p>是否已配置</p>
 * @method void setIsCustomized(boolean $IsCustomized) 设置<p>是否已配置</p>
 * @method array getInvalidKeys() 获取<p>不合法参数key</p>
 * @method void setInvalidKeys(array $InvalidKeys) 设置<p>不合法参数key</p>
 * @method string getUpdateTime() 获取<p>最近更新时间</p>
 * @method void setUpdateTime(string $UpdateTime) 设置<p>最近更新时间</p>
 */
class RiskRuleAccountParams extends AbstractModel
{
    /**
     * @var integer <p>用户AppID</p>
     */
    public $AppID;

    /**
     * @var string <p>自定义配置参数信息</p>
     */
    public $Params;

    /**
     * @var boolean <p>是否已配置</p>
     */
    public $IsCustomized;

    /**
     * @var array <p>不合法参数key</p>
     */
    public $InvalidKeys;

    /**
     * @var string <p>最近更新时间</p>
     */
    public $UpdateTime;

    /**
     * @param integer $AppID <p>用户AppID</p>
     * @param string $Params <p>自定义配置参数信息</p>
     * @param boolean $IsCustomized <p>是否已配置</p>
     * @param array $InvalidKeys <p>不合法参数key</p>
     * @param string $UpdateTime <p>最近更新时间</p>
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
        if (array_key_exists("AppID",$param) and $param["AppID"] !== null) {
            $this->AppID = $param["AppID"];
        }

        if (array_key_exists("Params",$param) and $param["Params"] !== null) {
            $this->Params = $param["Params"];
        }

        if (array_key_exists("IsCustomized",$param) and $param["IsCustomized"] !== null) {
            $this->IsCustomized = $param["IsCustomized"];
        }

        if (array_key_exists("InvalidKeys",$param) and $param["InvalidKeys"] !== null) {
            $this->InvalidKeys = $param["InvalidKeys"];
        }

        if (array_key_exists("UpdateTime",$param) and $param["UpdateTime"] !== null) {
            $this->UpdateTime = $param["UpdateTime"];
        }
    }
}
