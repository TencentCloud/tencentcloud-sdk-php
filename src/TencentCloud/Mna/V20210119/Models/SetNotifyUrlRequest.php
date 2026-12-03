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
namespace TencentCloud\Mna\V20210119\Models;
use TencentCloud\Common\AbstractModel;

/**
 * SetNotifyUrl请求参数结构体
 *
 * @method string getNotifyUrl() 获取<p>告警通知回调url</p>
 * @method void setNotifyUrl(string $NotifyUrl) 设置<p>告警通知回调url</p>
 * @method string getCallbackKey() 获取<p>告警通知回调key</p>
 * @method void setCallbackKey(string $CallbackKey) 设置<p>告警通知回调key</p>
 * @method integer getAlarmValue() 获取<p>流量包的告警阈值，设置阈值时则Url和Key不能为空</p><p>单位：%</p>
 * @method void setAlarmValue(integer $AlarmValue) 设置<p>流量包的告警阈值，设置阈值时则Url和Key不能为空</p><p>单位：%</p>
 */
class SetNotifyUrlRequest extends AbstractModel
{
    /**
     * @var string <p>告警通知回调url</p>
     */
    public $NotifyUrl;

    /**
     * @var string <p>告警通知回调key</p>
     */
    public $CallbackKey;

    /**
     * @var integer <p>流量包的告警阈值，设置阈值时则Url和Key不能为空</p><p>单位：%</p>
     */
    public $AlarmValue;

    /**
     * @param string $NotifyUrl <p>告警通知回调url</p>
     * @param string $CallbackKey <p>告警通知回调key</p>
     * @param integer $AlarmValue <p>流量包的告警阈值，设置阈值时则Url和Key不能为空</p><p>单位：%</p>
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
        if (array_key_exists("NotifyUrl",$param) and $param["NotifyUrl"] !== null) {
            $this->NotifyUrl = $param["NotifyUrl"];
        }

        if (array_key_exists("CallbackKey",$param) and $param["CallbackKey"] !== null) {
            $this->CallbackKey = $param["CallbackKey"];
        }

        if (array_key_exists("AlarmValue",$param) and $param["AlarmValue"] !== null) {
            $this->AlarmValue = $param["AlarmValue"];
        }
    }
}
