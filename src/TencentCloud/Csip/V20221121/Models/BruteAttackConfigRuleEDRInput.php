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
 * 密码破解判定规则（入参）
 *
 * @method integer getTimeRange() 获取<p>判定时长，单位分钟，取值1、5、10、15、20、30、60，各档不允许重复</p>
 * @method void setTimeRange(integer $TimeRange) 设置<p>判定时长，单位分钟，取值1、5、10、15、20、30、60，各档不允许重复</p>
 * @method integer getLoginFailTimes() 获取<p>判定阈值，登录失败（爆破）次数，大于0</p>
 * @method void setLoginFailTimes(integer $LoginFailTimes) 设置<p>判定阈值，登录失败（爆破）次数，大于0</p>
 */
class BruteAttackConfigRuleEDRInput extends AbstractModel
{
    /**
     * @var integer <p>判定时长，单位分钟，取值1、5、10、15、20、30、60，各档不允许重复</p>
     */
    public $TimeRange;

    /**
     * @var integer <p>判定阈值，登录失败（爆破）次数，大于0</p>
     */
    public $LoginFailTimes;

    /**
     * @param integer $TimeRange <p>判定时长，单位分钟，取值1、5、10、15、20、30、60，各档不允许重复</p>
     * @param integer $LoginFailTimes <p>判定阈值，登录失败（爆破）次数，大于0</p>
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
        if (array_key_exists("TimeRange",$param) and $param["TimeRange"] !== null) {
            $this->TimeRange = $param["TimeRange"];
        }

        if (array_key_exists("LoginFailTimes",$param) and $param["LoginFailTimes"] !== null) {
            $this->LoginFailTimes = $param["LoginFailTimes"];
        }
    }
}
