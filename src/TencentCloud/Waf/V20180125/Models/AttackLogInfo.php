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
namespace TencentCloud\Waf\V20180125\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 攻击日志详情
 *
 * @method string getContent() 获取<p>攻击日志的详情内容</p>
 * @method void setContent(string $Content) 设置<p>攻击日志的详情内容</p>
 * @method string getFileName() 获取<p>日志文件名称</p>
 * @method void setFileName(string $FileName) 设置<p>日志文件名称</p>
 * @method string getSource() 获取<p>日志来源</p>
 * @method void setSource(string $Source) 设置<p>日志来源</p>
 * @method string getTimeStamp() 获取<p>日志时间</p>
 * @method void setTimeStamp(string $TimeStamp) 设置<p>日志时间</p>
 */
class AttackLogInfo extends AbstractModel
{
    /**
     * @var string <p>攻击日志的详情内容</p>
     */
    public $Content;

    /**
     * @var string <p>日志文件名称</p>
     */
    public $FileName;

    /**
     * @var string <p>日志来源</p>
     */
    public $Source;

    /**
     * @var string <p>日志时间</p>
     */
    public $TimeStamp;

    /**
     * @param string $Content <p>攻击日志的详情内容</p>
     * @param string $FileName <p>日志文件名称</p>
     * @param string $Source <p>日志来源</p>
     * @param string $TimeStamp <p>日志时间</p>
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
        if (array_key_exists("Content",$param) and $param["Content"] !== null) {
            $this->Content = $param["Content"];
        }

        if (array_key_exists("FileName",$param) and $param["FileName"] !== null) {
            $this->FileName = $param["FileName"];
        }

        if (array_key_exists("Source",$param) and $param["Source"] !== null) {
            $this->Source = $param["Source"];
        }

        if (array_key_exists("TimeStamp",$param) and $param["TimeStamp"] !== null) {
            $this->TimeStamp = $param["TimeStamp"];
        }
    }
}
