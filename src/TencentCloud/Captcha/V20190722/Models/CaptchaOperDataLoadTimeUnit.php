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
namespace TencentCloud\Captcha\V20190722\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 操作数据查询方法DescribeCaptchaOperData 的返回结果，安全验证码加载耗时type = 1
 *
 * @method string getDateKey() 获取<p>时间</p>
 * @method void setDateKey(string $DateKey) 设置<p>时间</p>
 * @method float getMarketLoadTime() 获取<p>Market加载时间</p><p>单位：毫秒</p>
 * @method void setMarketLoadTime(float $MarketLoadTime) 设置<p>Market加载时间</p><p>单位：毫秒</p>
 * @method float getAppIdLoadTime() 获取<p>AppId加载时间</p><p>单位：毫秒</p>
 * @method void setAppIdLoadTime(float $AppIdLoadTime) 设置<p>AppId加载时间</p><p>单位：毫秒</p>
 */
class CaptchaOperDataLoadTimeUnit extends AbstractModel
{
    /**
     * @var string <p>时间</p>
     */
    public $DateKey;

    /**
     * @var float <p>Market加载时间</p><p>单位：毫秒</p>
     */
    public $MarketLoadTime;

    /**
     * @var float <p>AppId加载时间</p><p>单位：毫秒</p>
     */
    public $AppIdLoadTime;

    /**
     * @param string $DateKey <p>时间</p>
     * @param float $MarketLoadTime <p>Market加载时间</p><p>单位：毫秒</p>
     * @param float $AppIdLoadTime <p>AppId加载时间</p><p>单位：毫秒</p>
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
        if (array_key_exists("DateKey",$param) and $param["DateKey"] !== null) {
            $this->DateKey = $param["DateKey"];
        }

        if (array_key_exists("MarketLoadTime",$param) and $param["MarketLoadTime"] !== null) {
            $this->MarketLoadTime = $param["MarketLoadTime"];
        }

        if (array_key_exists("AppIdLoadTime",$param) and $param["AppIdLoadTime"] !== null) {
            $this->AppIdLoadTime = $param["AppIdLoadTime"];
        }
    }
}
